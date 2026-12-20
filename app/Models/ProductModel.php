<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'category_id', 'name', 'sku', 'type', 'price', 'cost', 'track_stock', 'stock_qty', 'image_path', 'is_active',
    ];
    protected $useTimestamps    = true;

    protected $validationRules = [
        'name'  => 'required|min_length[2]|max_length[150]',
        'price' => 'required|decimal|greater_than_equal_to[0]',
        'type'  => 'required|in_list[dish,product]',
    ];

    public function getActiveForPos(?int $categoryId = null): array
    {
        $builder = $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1)
            ->orderBy('categories.sort_order', 'ASC')
            ->orderBy('products.name', 'ASC');

        if ($categoryId) {
            $builder->where('products.category_id', $categoryId);
        }

        return $builder->findAll();
    }

    public function getWithCategory(?string $search = null, ?int $categoryId = null): array
    {
        $builder = $this->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->orderBy('products.name', 'ASC');

        if ($search) {
            $builder->groupStart()
                ->like('products.name', $search)
                ->orLike('products.sku', $search)
                ->orLike('categories.name', $search)
                ->groupEnd();
        }
        if ($categoryId) {
            $builder->where('products.category_id', $categoryId);
        }

        return $builder->findAll();
    }
}
