<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Usage: 'role:owner,manager'
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session  = session();
        $roleSlug = (string) $session->get('role_slug');

        if (! $roleSlug) {
            return redirect()->to(site_url('login'));
        }

        $allowed = array_filter(array_map('trim', $arguments ?? []));
        if ($allowed !== [] && ! in_array($roleSlug, $allowed, true)) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)->setJSON([
                    'success' => false,
                    'message' => 'You do not have permission to perform this action.',
                ]);
            }

            return redirect()->to(site_url('dashboard'))->with('error', 'You do not have permission to access that page.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
