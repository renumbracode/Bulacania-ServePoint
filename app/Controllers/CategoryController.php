<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    public function index()
    {
        $model = new CategoryModel();
        $categories = $model->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll();

        return view('categories/index', [
            'title'        => 'Categories',
            'pageTitle'    => 'Categories',
            'pageSubtitle' => 'Organize dishes and products for faster POS entry.',
            'categories'   => $categories,
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'sort_order' => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = url_title($name, '-', true);
        $model = new CategoryModel();
        // Ensure unique slug
        $base = $slug; $n = 2;
        while ($model->where('slug', $slug)->first()) { $slug = $base . '-' . $n++; }

        $id = $model->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?: 0),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ], true);

        (new AuditLogModel())->log([
            'action' => 'category.created', 'entity_type' => 'category', 'entity_id' => $id,
            'description' => 'Category created: ' . $name,
            'new_values' => ['name' => $name],
        ]);

        return redirect()->to(site_url('categories'))->with('success', 'Category added.');
    }

    public function update($id)
    {
        $model = new CategoryModel();
        $category = $model->find((int) $id);
        if (! $category) return redirect()->to(site_url('categories'))->with('error', 'Category not found.');

        $rules = ['name' => 'required|min_length[2]|max_length[100]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = url_title($name, '-', true);
        $base = $slug; $n = 2;
        while ($model->where('slug', $slug)->where('id !=', (int) $id)->first()) { $slug = $base . '-' . $n++; }

        $old = ['name' => $category['name'], 'is_active' => $category['is_active']];
        $model->update((int) $id, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?: 0),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        (new AuditLogModel())->log([
            'action' => 'category.updated', 'entity_type' => 'category', 'entity_id' => $id,
            'description' => 'Category updated: ' . $name,
            'old_values' => $old, 'new_values' => ['name' => $name, 'is_active' => $this->request->getPost('is_active') ? 1 : 0],
        ]);

        return redirect()->to(site_url('categories'))->with('success', 'Category updated.');
    }

    public function delete($id)
    {
        $model = new CategoryModel();
        $category = $model->find((int) $id);
        if (! $category) return redirect()->to(site_url('categories'))->with('error', 'Category not found.');

        $model->delete((int) $id);
        (new AuditLogModel())->log([
            'action' => 'category.deleted', 'entity_type' => 'category', 'entity_id' => $id,
            'description' => 'Category deleted: ' . $category['name'],
            'old_values' => ['name' => $category['name']],
        ]);

        return redirect()->to(site_url('categories'))->with('success', 'Category deleted.');
    }
}
