<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function index()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $search     = trim((string) $this->request->getGet('q'));
        $categoryId = (int) ($this->request->getGet('category_id') ?: 0);

        $products = $productModel->getWithCategory($search ?: null, $categoryId ?: null);
        $categories = $categoryModel->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll();

        return view('products/index', [
            'title'        => 'Products',
            'pageTitle'    => 'Products & Dishes',
            'pageSubtitle' => 'Manage sellable dishes and items used by the POS.',
            'products'     => $products,
            'categories'   => $categories,
            'search'       => $search,
            'categoryId'   => $categoryId,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'  => 'required|min_length[2]|max_length[150]',
            'price' => 'required|decimal|greater_than_equal_to[0]',
            'type'  => 'required|in_list[dish,product]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ProductModel();
        $data = $this->collectProductData();
        $data['image_path'] = $this->handleImageUpload();

        $id = $model->insert($data, true);

        (new AuditLogModel())->log([
            'action' => 'product.created', 'entity_type' => 'product', 'entity_id' => $id,
            'description' => 'Product created: ' . $data['name'],
            'new_values' => ['name' => $data['name'], 'price' => $data['price']],
        ]);

        return redirect()->to(site_url('products'))->with('success', 'Product saved.');
    }

    public function update($id)
    {
        $model = new ProductModel();
        $product = $model->find((int) $id);
        if (! $product) return redirect()->to(site_url('products'))->with('error', 'Product not found.');

        $rules = [
            'name'  => 'required|min_length[2]|max_length[150]',
            'price' => 'required|decimal|greater_than_equal_to[0]',
            'type'  => 'required|in_list[dish,product]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->collectProductData();
        $newImage = $this->handleImageUpload();
        if ($newImage) {
            $data['image_path'] = $newImage;
        }

        $old = ['name' => $product['name'], 'price' => $product['price'], 'is_active' => $product['is_active']];
        $model->update((int) $id, $data);

        (new AuditLogModel())->log([
            'action' => 'product.updated', 'entity_type' => 'product', 'entity_id' => $id,
            'description' => 'Product updated: ' . $data['name'],
            'old_values' => $old, 'new_values' => ['name' => $data['name'], 'price' => $data['price'], 'is_active' => $data['is_active']],
        ]);

        return redirect()->to(site_url('products'))->with('success', 'Product updated.');
    }

    public function delete($id)
    {
        $model = new ProductModel();
        $product = $model->find((int) $id);
        if (! $product) return redirect()->to(site_url('products'))->with('error', 'Product not found.');

        $model->delete((int) $id);
        (new AuditLogModel())->log([
            'action' => 'product.deleted', 'entity_type' => 'product', 'entity_id' => $id,
            'description' => 'Product deleted: ' . $product['name'],
            'old_values' => ['name' => $product['name']],
        ]);

        return redirect()->to(site_url('products'))->with('success', 'Product deleted.');
    }

    private function collectProductData(): array
    {
        return [
            'category_id' => $this->request->getPost('category_id') ?: null,
            'name'        => trim((string) $this->request->getPost('name')),
            'sku'         => trim((string) $this->request->getPost('sku')) ?: null,
            'type'        => (string) $this->request->getPost('type'),
            'price'       => (float) $this->request->getPost('price'),
            'cost'        => (float) ($this->request->getPost('cost') ?: 0),
            'track_stock' => $this->request->getPost('track_stock') ? 1 : 0,
            'stock_qty'   => (float) ($this->request->getPost('stock_qty') ?: 0),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }

    private function handleImageUpload(): ?string
    {
        $file = $this->request->getFile('image');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        $mime = (string) $file->getMimeType();
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }
        $dir = FCPATH . 'uploads/products';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $name = $file->getRandomName();
        $file->move($dir, $name);
        return 'uploads/products/' . $name;
    }
}
