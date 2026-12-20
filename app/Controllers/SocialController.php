<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\DailyMenuModel;
use App\Models\FacebookAccountModel;
use App\Models\SocialPostModel;
use App\Services\MenuService;
use Config\Database;

class SocialController extends BaseController
{
    public function index()
    {
        $account = (new FacebookAccountModel())->orderBy('id', 'DESC')->first();
        $posts = (new SocialPostModel())
            ->select('social_posts.*, daily_menus.menu_date, facebook_accounts.page_name')
            ->join('daily_menus', 'daily_menus.id = social_posts.daily_menu_id', 'left')
            ->join('facebook_accounts', 'facebook_accounts.id = social_posts.facebook_account_id', 'left')
            ->orderBy('social_posts.created_at', 'DESC')->limit(50)->findAll();
        $menus = (new DailyMenuModel())->orderBy('menu_date', 'DESC')->limit(30)->findAll();
        $todayMenu = (new DailyMenuModel())->where('menu_date', date('Y-m-d'))->first();
        return view('social/index', [
            'title' => 'Social Media',
            'pageTitle' => 'Social Media Marketing',
            'pageSubtitle' => 'Generate daily menu posters/captions and publish to Facebook.',
            'account' => $account,
            'posts' => $posts,
            'menus' => $menus,
            'todayMenu' => $todayMenu,
        ]);
    }

    public function saveAccount()
    {
        $model = new FacebookAccountModel();
        $existing = $model->orderBy('id', 'DESC')->first();
        $data = [
            'platform' => 'facebook',
            'page_name' => trim((string) $this->request->getPost('page_name')) ?: null,
            'page_id' => trim((string) $this->request->getPost('page_id')) ?: null,
            'access_token' => trim((string) $this->request->getPost('access_token')) ?: null,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];
        if ($existing) {
            $model->update($existing['id'], $data);
            $id = $existing['id'];
        } else {
            $id = $model->insert($data, true);
        }
        (new AuditLogModel())->log(['action' => 'facebook.connected', 'entity_type' => 'facebook_account', 'entity_id' => $id, 'description' => 'Facebook account settings saved.']);
        return redirect()->to(site_url('social'))->with('success', 'Facebook account settings saved.');
    }

    public function generate($menuId)
    {
        $menu = (new DailyMenuModel())->find((int) $menuId);
        if (! $menu) return redirect()->to(site_url('social'))->with('error', 'Menu not found.');
        (new MenuService())->syncSoldOut((int) $menuId);
        $items = (new MenuService())->getMenuItemsWithSales((int) $menuId);
        $caption = $this->buildCaption($menu, $items);
        $imagePath = $this->generatePoster($menu, $items);

        $postId = (new SocialPostModel())->insert([
            'facebook_account_id' => ($acct = (new FacebookAccountModel())->orderBy('id', 'DESC')->first()) ? $acct['id'] : null,
            'daily_menu_id' => (int) $menuId,
            'post_type' => 'daily_menu',
            'caption' => $caption,
            'image_path' => $imagePath,
            'status' => 'generated',
            'created_by' => (int) session('user_id'),
        ], true);

        (new AuditLogModel())->log(['action' => 'social.generated', 'entity_type' => 'social_post', 'entity_id' => $postId, 'description' => 'Menu poster/caption generated for ' . $menu['menu_date']]);
        return redirect()->to(site_url('social/posts/' . $postId))->with('success', 'Poster and caption generated.');
    }

    public function showPost($id)
    {
        $post = (new SocialPostModel())
            ->select('social_posts.*, daily_menus.menu_date, daily_menus.title as menu_title, facebook_accounts.page_name, facebook_accounts.page_id')
            ->join('daily_menus', 'daily_menus.id = social_posts.daily_menu_id', 'left')
            ->join('facebook_accounts', 'facebook_accounts.id = social_posts.facebook_account_id', 'left')
            ->where('social_posts.id', (int) $id)->first();
        if (! $post) return redirect()->to(site_url('social'))->with('error', 'Post not found.');
        $account = (new FacebookAccountModel())->orderBy('id', 'DESC')->first();
        return view('social/post_show', [
            'title' => 'Social Post',
            'pageTitle' => 'Menu Post Preview',
            'pageSubtitle' => 'Preview, copy, download, or publish.',
            'post' => $post,
            'account' => $account,
        ]);
    }

    public function publish($id)
    {
        $postModel = new SocialPostModel();
        $post = $postModel->find((int) $id);
        if (! $post) return redirect()->to(site_url('social'))->with('error', 'Post not found.');

        $account = (new FacebookAccountModel())->orderBy('id', 'DESC')->first();
        if (! $account || empty($account['access_token']) || empty($account['page_id']) || (int) $account['is_active'] !== 1) {
            $postModel->update((int) $id, ['status' => 'failed', 'error_message' => 'Facebook Page is not connected/configured. Use manual download/copy fallback.']);
            return redirect()->to(site_url('social/posts/' . $id))->with('error', 'Facebook not configured. Use manual fallback (download poster / copy caption).');
        }

        try {
            $result = $this->publishToFacebook($account, $post);
            $postModel->update((int) $id, [
                'facebook_account_id' => $account['id'],
                'status' => 'published',
                'platform_post_id' => $result['id'] ?? null,
                'published_at' => date('Y-m-d H:i:s'),
                'error_message' => null,
            ]);
            (new AuditLogModel())->log(['action' => 'social.published', 'entity_type' => 'social_post', 'entity_id' => $id, 'description' => 'Post published to Facebook page ' . ($account['page_name'] ?? $account['page_id'])]);
            return redirect()->to(site_url('social/posts/' . $id))->with('success', 'Published to Facebook.');
        } catch (\Throwable $e) {
            $postModel->update((int) $id, ['status' => 'failed', 'error_message' => $e->getMessage()]);
            return redirect()->to(site_url('social/posts/' . $id))->with('error', 'Publish failed: ' . $e->getMessage());
        }
    }

    public function downloadPoster($id)
    {
        $post = (new SocialPostModel())->find((int) $id);
        if (! $post || empty($post['image_path'])) return redirect()->back()->with('error', 'Poster not found.');
        $full = WRITEPATH . ltrim($post['image_path'], '/\\');
        if (! is_file($full)) return redirect()->back()->with('error', 'Poster file missing.');

        if ($this->request->getGet('preview') === '1') {
            return $this->response
                ->setHeader('Content-Type', 'image/png')
                ->setBody((string) file_get_contents($full));
        }

        return $this->response->download($full, null)->setFileName('bulacania-menu-poster-' . $post['id'] . '.png');
    }

    private function buildCaption(array $menu, array $items): string
    {
        $storeName = setting('store.name', 'Bulacania Carinderia');
        $dateLabel = date('F j, Y', strtotime($menu['menu_date']));
        $lines = [];
        $lines[] = '🍽️ ' . strtoupper($storeName) . ' - DAILY MENU';
        $lines[] = '📅 ' . $dateLabel;
        if (!empty($menu['title'])) $lines[] = $menu['title'];
        $lines[] = '';
        $lines[] = 'Today\'s ulam:';
        $available = 0;
        foreach ($items as $it) {
            if ((int) $it['is_available'] !== 1) continue;
            $soldOut = !empty($it['is_sold_out_effective']);
            $name = $it['product_name'] ?? 'Item';
            $price = number_format((float) $it['price'], 2);
            $lines[] = ($soldOut ? '❌ ' : '✅ ') . $name . ' - ₱' . $price . ($soldOut ? ' (Sold Out)' : '');
            $available++;
        }
        if ($available === 0) $lines[] = '(Menu items will be posted soon.)';
        $lines[] = '';
        $lines[] = 'Message us for orders and reservations. Tara kain! 😋';
        $lines[] = '#BulacaniaCarinderia #DailyMenu #Carinderia #LutongBahay';
        return implode("\n", $lines);
    }

    private function generatePoster(array $menu, array $items): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $width = 1080;
        $height = 1350;
        $img = imagecreatetruecolor($width, $height);
        imagealphablending($img, true);
        imagesavealpha($img, true);

        $bg        = imagecolorallocate($img, 251, 246, 241);
        $bg2       = imagecolorallocate($img, 245, 236, 228);
        $maroon    = imagecolorallocate($img, 166, 58, 43);
        $dark      = imagecolorallocate($img, 44, 42, 41);
        $muted     = imagecolorallocate($img, 111, 107, 103);
        $white     = imagecolorallocate($img, 255, 255, 255);
        $cream     = imagecolorallocate($img, 255, 248, 242);
        $accent    = imagecolorallocate($img, 240, 164, 58);
        $accentL   = imagecolorallocate($img, 255, 226, 170);
        $line      = imagecolorallocate($img, 231, 222, 214);
        $shadow    = imagecolorallocate($img, 228, 218, 210);

        imagefilledrectangle($img, 0, 0, $width, $height, $bg);
        $this->drawFilledCircle($img, 980, 180, 260, $bg2);
        $this->drawFilledCircle($img, 80, 1180, 220, $bg2);
        $this->drawFilledCircle($img, 540, 760, 420, imagecolorallocate($img, 248, 241, 235));

        imagefilledrectangle($img, 0, 0, $width, 300, $maroon);
        for ($i = 0; $i < 60; $i++) {
            $r = max(0, 166 - (int) ($i * 0.6));
            $g = max(0, 58 - (int) ($i * 0.2));
            $b = max(0, 43 - (int) ($i * 0.1));
            $c = imagecolorallocate($img, (int) $r, (int) $g, (int) $b);
            imageline($img, 0, $i, $width, $i, $c);
        }
        imagefilledrectangle($img, 0, 286, $width, 300, $accent);
        $this->drawCircleOutline($img, 980, 70, 140, imagecolorallocate($img, 186, 78, 63), 3);
        $this->drawCircleOutline($img, 1020, 140, 90, imagecolorallocate($img, 186, 78, 63), 2);
        $this->drawFilledCircle($img, 1040, 260, 34, $accent);

        $storeName = setting('store.name', 'Bulacania Carinderia');
        $dateLabel = date('l, F j, Y', strtotime($menu['menu_date']));
        $menuTitle = trim((string) ($menu['title'] ?? ''));

        $logoX = 110;
        $logoY = 120;
        $logoR = 72;
        $this->drawFilledCircle($img, $logoX, $logoY, $logoR + 6, $accent);
        $this->drawFilledCircle($img, $logoX, $logoY, $logoR, $white);
        $logoPath = $this->resolvePublicImage(brand_mark_url());
        if ($logoPath && is_file($logoPath)) {
            $this->drawImageInCircle($img, $logoPath, $logoX, $logoY, $logoR - 6);
        } else {
            $this->drawCenteredText($img, 5, $logoX, $logoY - 8, 'BC', $maroon);
        }

        $this->drawText($img, 5, 210, 62, strtoupper($storeName), $white, true);
        $this->drawText($img, 5, 210, 108, "TODAY'S MENU", $accentL, true);
        $this->drawText($img, 4, 210, 165, $dateLabel, $cream);
        if ($menuTitle !== '' && strtolower($menuTitle) !== 'daily menu') {
            $this->drawText($img, 3, 210, 205, $menuTitle, $cream);
        }

        $y = 350;
        $this->drawText($img, 5, 70, $y, 'Our Specials', $dark, true);
        $this->drawText($img, 3, 72, $y + 38, 'Freshly cooked. Masarap. Sulit.', $muted);
        imageline($img, 70, $y + 72, $width - 70, $y + 72, $line);
        imagefilledrectangle($img, 70, $y + 70, 220, $y + 75, $accent);

        $displayItems = array_values(array_filter($items, static function ($it) {
            return (int) ($it['is_available'] ?? 0) === 1;
        }));
        if (empty($displayItems)) {
            $displayItems = array_values($items);
        }
        $displayItems = array_slice($displayItems, 0, 9);

        $count = count($displayItems);
        $cols = $count <= 2 ? 2 : 3;
        if ($count === 1) {
            $cols = 1;
        }
        $gridTop = $y + 105;
        $gridBottom = 1140;
        $gridH = $gridBottom - $gridTop;
        $rows = max(1, (int) ceil($count / $cols));
        $cellW = (int) floor(($width - 120) / $cols);
        $cellH = (int) floor($gridH / $rows);
        $circleD = $cols === 3 ? 210 : ($cols === 2 ? 260 : 320);
        if ($rows >= 3) {
            $circleD = min($circleD, 190);
        }
        $circleR = (int) floor($circleD / 2);

        foreach ($displayItems as $idx => $it) {
            $row = (int) floor($idx / $cols);
            $col = $idx % $cols;
            $itemsInRow = min($cols, $count - ($row * $cols));
            $rowOffset = (int) floor((($cols - $itemsInRow) * $cellW) / 2);
            $cx = 60 + $rowOffset + ($col * $cellW) + (int) floor($cellW / 2);
            $cy = $gridTop + ($row * $cellH) + $circleR + 10;

            $soldOut = ! empty($it['is_sold_out_effective']);
            $name = (string) ($it['product_name'] ?? 'Menu Item');
            $priceNum = (float) ($it['price'] ?? 0);
            $price = 'P' . ($priceNum == floor($priceNum) ? number_format($priceNum, 0) : number_format($priceNum, 2));

            $this->drawFilledCircle($img, $cx + 4, $cy + 6, $circleR + 6, $shadow);
            $ringColor = $soldOut ? imagecolorallocate($img, 200, 200, 200) : $accent;
            $this->drawFilledCircle($img, $cx, $cy, $circleR + 6, $ringColor);
            $this->drawFilledCircle($img, $cx, $cy, $circleR + 2, $white);

            $imgPath = $this->resolveProductImage($it['image_path'] ?? null);
            $drawn = false;
            if ($imgPath) {
                $drawn = $this->drawImageInCircle($img, $imgPath, $cx, $cy, $circleR);
            }
            if (! $drawn) {
                $this->drawFoodPlaceholder($img, $cx, $cy, $circleR, $name, $soldOut);
            }
            if ($soldOut) {
                $this->drawSoldOutOverlay($img, $cx, $cy, $circleR);
            }

            $badgeText = $price;
            $badgeW = max(86, (int) (strlen($badgeText) * 13) + 28);
            $badgeH = 40;
            $badgeX = $cx + $circleR - $badgeW + 10;
            $badgeY = $cy + $circleR - 34;
            $badgeColor = $soldOut ? imagecolorallocate($img, 120, 120, 120) : $maroon;
            $this->drawRoundedRect($img, $badgeX, $badgeY, $badgeX + $badgeW, $badgeY + $badgeH, 18, $badgeColor);
            $this->drawText($img, 4, $badgeX + 14, $badgeY + 10, $badgeText, $white, true);

            $displayName = $name;
            $maxChars = $cols === 3 ? 16 : 22;
            if (mb_strlen($displayName) > $maxChars) {
                $displayName = mb_substr($displayName, 0, $maxChars - 2) . '..';
            }
            $nameY = $cy + $circleR + 20;
            $nameColor = $soldOut ? $muted : $dark;
            $this->drawCenteredText($img, 4, $cx, $nameY, $displayName, $nameColor);
            if ($soldOut) {
                $this->drawCenteredText($img, 2, $cx, $nameY + 26, 'SOLD OUT', $maroon);
            }
        }

        if ($count === 0) {
            $this->drawCenteredText($img, 5, (int) ($width / 2), 700, 'Menu will be posted soon!', $muted);
        }

        imagefilledrectangle($img, 0, 1195, $width, $height, $maroon);
        imagefilledrectangle($img, 0, 1195, $width, 1202, $accent);
        $this->drawText($img, 5, 70, 1232, 'Tara kain sa Bulacania!', $white, true);
        $contact = trim((string) setting('store.contact', ''));
        $addr = trim((string) setting('store.address', ''));
        $line2 = trim(($contact ? 'Contact: ' . $contact : '') . ($addr ? '  |  ' . $addr : ''), ' |');
        if ($line2 !== '') {
            $this->drawText($img, 3, 70, 1278, $line2, $cream);
        }
        $this->drawText($img, 3, 70, 1308, 'Message us for orders & reservations.', $accentL);
        $this->drawText($img, 3, 780, 1308, 'Bulacania ServePoint', $cream);

        $dir = WRITEPATH . 'uploads/posters';
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $filename = 'menu-' . $menu['menu_date'] . '-' . time() . '.png';
        $full = $dir . DIRECTORY_SEPARATOR . $filename;
        imagepng($img, $full);
        imagedestroy($img);

        return 'uploads/posters/' . $filename;
    }

    private function resolvePublicImage(string $urlOrPath): ?string
    {
        $path = $urlOrPath;
        $base = rtrim(base_url('/'), '/');
        if (str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR);
        $candidates = [
            FCPATH . $path,
            ROOTPATH . 'public' . DIRECTORY_SEPARATOR . $path,
            ROOTPATH . $path,
        ];
        foreach ($candidates as $c) {
            if (is_file($c)) {
                return $c;
            }
        }
        return null;
    }

    private function resolveProductImage(?string $imagePath): ?string
    {
        if (empty($imagePath)) {
            return null;
        }
        $imagePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($imagePath, '/\\'));
        $candidates = [
            FCPATH . $imagePath,
            ROOTPATH . 'public' . DIRECTORY_SEPARATOR . $imagePath,
            WRITEPATH . $imagePath,
            ROOTPATH . $imagePath,
        ];
        foreach ($candidates as $c) {
            if (is_file($c)) {
                return $c;
            }
        }
        return null;
    }

    private function loadImage(string $path)
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png'         => @imagecreatefrompng($path),
            'gif'         => @imagecreatefromgif($path),
            'webp'        => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
            default       => null,
        };
    }

    private function drawImageInCircle($img, string $path, int $cx, int $cy, int $radius): bool
    {
        $src = $this->loadImage($path);
        if (! $src) {
            return false;
        }
        $sw = imagesx($src);
        $sh = imagesy($src);
        $size = min($sw, $sh);
        $sx = (int) floor(($sw - $size) / 2);
        $sy = (int) floor(($sh - $size) / 2);
        $diam = $radius * 2;
        $tmp = imagecreatetruecolor($diam, $diam);
        imagealphablending($tmp, false);
        imagesavealpha($tmp, true);
        $transparent = imagecolorallocatealpha($tmp, 0, 0, 0, 127);
        imagefill($tmp, 0, 0, $transparent);
        imagecopyresampled($tmp, $src, 0, 0, $sx, $sy, $diam, $diam, $size, $size);
        for ($x = 0; $x < $diam; $x++) {
            for ($y = 0; $y < $diam; $y++) {
                $dx = $x - $radius;
                $dy = $y - $radius;
                if (($dx * $dx + $dy * $dy) > ($radius * $radius)) {
                    imagesetpixel($tmp, $x, $y, $transparent);
                }
            }
        }
        imagealphablending($img, true);
        imagecopy($img, $tmp, $cx - $radius, $cy - $radius, 0, 0, $diam, $diam);
        imagedestroy($tmp);
        imagedestroy($src);

        return true;
    }

    private function drawFoodPlaceholder($img, int $cx, int $cy, int $radius, string $name, bool $soldOut = false): void
    {
        $palettes = [
            [245, 225, 210],
            [250, 235, 215],
            [242, 228, 220],
            [248, 232, 205],
            [240, 226, 218],
        ];
        $idx = abs((int) crc32($name)) % count($palettes);
        $p = $palettes[$idx];
        $bg = $soldOut ? imagecolorallocate($img, 225, 225, 225) : imagecolorallocate($img, $p[0], $p[1], $p[2]);
        $this->drawFilledCircle($img, $cx, $cy, $radius, $bg);

        $inner = $soldOut
            ? imagecolorallocate($img, 210, 210, 210)
            : imagecolorallocate($img, max(0, $p[0] - 12), max(0, $p[1] - 12), max(0, $p[2] - 12));
        $this->drawCircleOutline($img, $cx, $cy, (int) ($radius * 0.72), $inner, 2);

        $plate = $soldOut ? imagecolorallocate($img, 180, 180, 180) : imagecolorallocate($img, 210, 185, 170);
        $this->drawCircleOutline($img, $cx, $cy + 10, (int) ($radius * 0.28), $plate, 3);
        $this->drawCircleOutline($img, $cx, $cy + 10, (int) ($radius * 0.16), $plate, 2);

        $fork = $soldOut ? imagecolorallocate($img, 170, 170, 170) : imagecolorallocate($img, 190, 150, 130);
        imagefilledrectangle($img, $cx - 38, $cy - 28, $cx - 34, $cy + 28, $fork);
        imagefilledrectangle($img, $cx - 46, $cy - 28, $cx - 42, $cy - 4, $fork);
        imagefilledrectangle($img, $cx - 38, $cy - 28, $cx - 34, $cy - 4, $fork);
        imagefilledrectangle($img, $cx - 30, $cy - 28, $cx - 26, $cy - 4, $fork);

        $spoon = $fork;
        imagefilledrectangle($img, $cx + 34, $cy - 6, $cx + 38, $cy + 28, $spoon);
        imagefilledellipse($img, $cx + 36, $cy - 16, 14, 22, $spoon);

        $initial = mb_strtoupper(mb_substr(trim($name), 0, 1));
        $textColor = $soldOut ? imagecolorallocate($img, 140, 140, 140) : imagecolorallocate($img, 166, 58, 43);
        $this->drawCenteredText($img, 5, $cx, $cy - (int) ($radius * 0.60), $initial, $textColor);
    }

    private function drawSoldOutOverlay($img, int $cx, int $cy, int $radius): void
    {
        $diam = $radius * 2;
        $tmp = imagecreatetruecolor($diam, $diam);
        imagealphablending($tmp, false);
        imagesavealpha($tmp, true);
        $transparent = imagecolorallocatealpha($tmp, 0, 0, 0, 127);
        imagefill($tmp, 0, 0, $transparent);
        $shade = imagecolorallocatealpha($tmp, 40, 40, 40, 60);
        for ($x = 0; $x < $diam; $x++) {
            for ($y = 0; $y < $diam; $y++) {
                $dx = $x - $radius;
                $dy = $y - $radius;
                if (($dx * $dx + $dy * $dy) <= ($radius * $radius)) {
                    imagesetpixel($tmp, $x, $y, $shade);
                }
            }
        }
        imagealphablending($img, true);
        imagecopy($img, $tmp, $cx - $radius, $cy - $radius, 0, 0, $diam, $diam);
        imagedestroy($tmp);

        $ribbon = imagecolorallocate($img, 166, 58, 43);
        imagefilledrectangle($img, $cx - $radius + 10, $cy - 16, $cx + $radius - 10, $cy + 18, $ribbon);
        $this->drawCenteredText($img, 5, $cx, $cy - 8, 'SOLD OUT', imagecolorallocate($img, 255, 255, 255));
    }

    private function drawFilledCircle($img, int $cx, int $cy, int $radius, int $color): void
    {
        imagefilledellipse($img, $cx, $cy, $radius * 2, $radius * 2, $color);
    }

    private function drawCircleOutline($img, int $cx, int $cy, int $radius, int $color, int $thickness = 1): void
    {
        for ($i = 0; $i < $thickness; $i++) {
            imageellipse($img, $cx, $cy, ($radius - $i) * 2, ($radius - $i) * 2, $color);
        }
    }

    private function drawRoundedRect($img, int $x1, int $y1, int $x2, int $y2, int $radius, int $color): void
    {
        $radius = min($radius, (int) floor(($x2 - $x1) / 2), (int) floor(($y2 - $y1) / 2));
        imagefilledrectangle($img, $x1 + $radius, $y1, $x2 - $radius, $y2, $color);
        imagefilledrectangle($img, $x1, $y1 + $radius, $x2, $y2 - $radius, $color);
        imagefilledellipse($img, $x1 + $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($img, $x2 - $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($img, $x1 + $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($img, $x2 - $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
    }

    private function drawCenteredText($img, int $font, int $cx, int $y, string $text, int $color): void
    {
        $text = $this->safeText($text);
        $w = imagefontwidth($font) * strlen($text);
        $x = (int) ($cx - ($w / 2));
        imagestring($img, $font, $x, $y, $text, $color);
        if ($font >= 5) {
            imagestring($img, $font, $x + 1, $y, $text, $color);
        }
    }

    private function drawText($img, int $font, int $x, int $y, string $text, int $color, bool $bold = false): void
    {
        $text = $this->safeText($text);
        imagestring($img, $font, $x, $y, $text, $color);
        if ($bold || $font >= 5) {
            imagestring($img, $font, $x + 1, $y, $text, $color);
        }
    }

    private function safeText(string $text): string
    {
        $converted = @mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
        if ($converted === false || $converted === '') {
            $converted = iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $text);
        }

        return $converted !== false && $converted !== '' ? $converted : $text;
    }

    private function publishToFacebook(array $account, array $post): array
    {
        $pageId = $account['page_id'];
        $token = $account['access_token'];
        $caption = $post['caption'] ?? '';
        $imagePath = $post['image_path'] ?? null;

        $endpoint = "https://graph.facebook.com/v20.0/{$pageId}/";
        $params = ['access_token' => $token];

        if ($imagePath) {
            $full = WRITEPATH . ltrim($imagePath, '/\\');
            if (is_file($full)) {
                $endpoint .= 'photos';
                $params['caption'] = $caption;
                $params['source'] = new \CURLFile($full, 'image/png', basename($full));
            } else {
                $endpoint .= 'feed';
                $params['message'] = $caption;
            }
        } else {
            $endpoint .= 'feed';
            $params['message'] = $caption;
        }

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            throw new \RuntimeException('cURL error: ' . $err);
        }
        $json = json_decode($response, true);
        if ($http >= 400 || isset($json['error'])) {
            $msg = $json['error']['message'] ?? ('HTTP ' . $http);
            throw new \RuntimeException($msg);
        }
        return $json ?: [];
    }
}
