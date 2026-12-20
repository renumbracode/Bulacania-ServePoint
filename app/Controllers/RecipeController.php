<?php
namespace App\Controllers;
use App\Models\AuditLogModel;
use App\Models\IngredientModel;
use App\Models\ProductModel;
use App\Models\RecipeItemModel;
use App\Models\RecipeModel;

class RecipeController extends BaseController {
    public function index() {
        $db = \Config\Database::connect();
        $products = $db->table('products')
            ->select('products.id, products.name, products.price, products.is_active, categories.name as category_name, recipes.id as recipe_id')
            ->join('categories','categories.id = products.category_id','left')
            ->join('recipes','recipes.product_id = products.id','left')
            ->where('products.deleted_at', null)
            ->orderBy('products.name','ASC')->get()->getResultArray();
        return view('inventory/recipes', [
            'title'=>'Recipes','pageTitle'=>'Recipe Management','pageSubtitle'=>'Define ingredient quantities per dish for automatic stock deduction.',
            'products'=>$products,
        ]);
    }

    public function edit($productId) {
        $product = (new ProductModel())->find((int)$productId);
        if (!$product) return redirect()->to(site_url('recipes'))->with('error','Product not found.');
        $recipeModel = new RecipeModel();
        $recipe = $recipeModel->where('product_id',(int)$productId)->first();
        $items = [];
        if ($recipe) {
            $db = \Config\Database::connect();
            $items = $db->table('recipe_items')
                ->select('recipe_items.*, ingredients.name as ingredient_name, units.abbreviation as unit_abbr')
                ->join('ingredients','ingredients.id = recipe_items.ingredient_id','left')
                ->join('units','units.id = ingredients.unit_id','left')
                ->where('recipe_items.recipe_id', $recipe['id'])->get()->getResultArray();
        }
        return view('inventory/recipe_edit', [
            'title'=>'Edit Recipe','pageTitle'=>'Recipe: '.$product['name'],'pageSubtitle'=>'Set ingredient quantities used per serving/sale.',
            'product'=>$product,'recipe'=>$recipe,'items'=>$items,
            'ingredients'=>(new IngredientModel())->getWithUnit(),
        ]);
    }

    public function save($productId) {
        $product = (new ProductModel())->find((int)$productId);
        if (!$product) return redirect()->to(site_url('recipes'))->with('error','Product not found.');
        $itemsJson = (string)$this->request->getPost('items_json');
        $items = json_decode($itemsJson, true);
        if (!is_array($items)) $items = [];

        $db = \Config\Database::connect();
        $recipeModel = new RecipeModel();
        $recipeItemModel = new RecipeItemModel();
        $now = date('Y-m-d H:i:s');

        $db->transException(true)->transStart();
        $recipe = $recipeModel->where('product_id',(int)$productId)->first();
        if (!$recipe) {
            $recipeId = $recipeModel->insert(['product_id'=>(int)$productId,'notes'=>trim((string)$this->request->getPost('notes')) ?: null,'created_at'=>$now,'updated_at'=>$now], true);
        } else {
            $recipeId = (int)$recipe['id'];
            $recipeModel->update($recipeId, ['notes'=>trim((string)$this->request->getPost('notes')) ?: null,'updated_at'=>$now]);
            $recipeItemModel->where('recipe_id',$recipeId)->delete();
        }

        $count = 0;
        foreach ($items as $it) {
            $ingredientId = (int)($it['ingredient_id'] ?? 0);
            $qty = (float)($it['qty'] ?? 0);
            if ($ingredientId <= 0 || $qty <= 0) continue;
            $recipeItemModel->insert([
                'recipe_id'=>$recipeId,'ingredient_id'=>$ingredientId,'qty'=>$qty,'created_at'=>$now,
            ]);
            $count++;
        }
        (new AuditLogModel())->log(['action'=>'recipe.saved','entity_type'=>'recipe','entity_id'=>$recipeId,'description'=>'Recipe saved for '.$product['name'].' ('.$count.' ingredients).']);
        $db->transComplete();

        return redirect()->to(site_url('recipes/'.$productId.'/edit'))->with('success','Recipe saved.');
    }
}
