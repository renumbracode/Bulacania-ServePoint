<?php
namespace App\Controllers;
use App\Models\AuditLogModel;
use App\Models\IngredientModel;
use App\Models\StockMovementModel;
use App\Models\UnitModel;
use App\Services\InventoryService;

class IngredientController extends BaseController {
    public function index() {
        $ingredients = (new IngredientModel())->getWithUnit();
        $units = (new UnitModel())->orderBy('name','ASC')->findAll();
        $low = array_filter($ingredients, fn($i) => (float)$i['current_stock'] <= (float)$i['reorder_level']);
        return view('inventory/ingredients', [
            'title'=>'Ingredients','pageTitle'=>'Ingredients & Stock','pageSubtitle'=>'Track raw ingredients, stock levels, and adjustments.',
            'ingredients'=>$ingredients,'units'=>$units,'lowCount'=>count($low),
        ]);
    }

    public function store() {
        $name = trim((string)$this->request->getPost('name'));
        if ($name === '') return redirect()->back()->with('error','Ingredient name is required.');
        $model = new IngredientModel();
        $id = $model->insert([
            'name'=>$name,
            'unit_id'=>$this->request->getPost('unit_id') ?: null,
            'current_stock'=>(float)($this->request->getPost('current_stock') ?: 0),
            'reorder_level'=>(float)($this->request->getPost('reorder_level') ?: 0),
            'cost_per_unit'=>(float)($this->request->getPost('cost_per_unit') ?: 0),
            'is_active'=>$this->request->getPost('is_active') ? 1 : 0,
        ], true);
        (new AuditLogModel())->log(['action'=>'ingredient.created','entity_type'=>'ingredient','entity_id'=>$id,'description'=>'Ingredient created: '.$name]);
        return redirect()->to(site_url('ingredients'))->with('success','Ingredient saved.');
    }

    public function update($id) {
        $model = new IngredientModel(); $ing = $model->find((int)$id);
        if (!$ing) return redirect()->to(site_url('ingredients'))->with('error','Ingredient not found.');
        $name = trim((string)$this->request->getPost('name'));
        if ($name==='') return redirect()->back()->with('error','Name is required.');
        $model->update((int)$id, [
            'name'=>$name,
            'unit_id'=>$this->request->getPost('unit_id') ?: null,
            'reorder_level'=>(float)($this->request->getPost('reorder_level') ?: 0),
            'cost_per_unit'=>(float)($this->request->getPost('cost_per_unit') ?: 0),
            'is_active'=>$this->request->getPost('is_active') ? 1 : 0,
        ]);
        (new AuditLogModel())->log(['action'=>'ingredient.updated','entity_type'=>'ingredient','entity_id'=>$id,'description'=>'Ingredient updated: '.$name]);
        return redirect()->to(site_url('ingredients'))->with('success','Ingredient updated.');
    }

    public function adjust($id) {
        try {
            (new InventoryService())->adjustStock(
                (int)$id,
                (string)$this->request->getPost('direction'),
                (float)$this->request->getPost('quantity'),
                trim((string)$this->request->getPost('notes')),
                (int)session('user_id'),
                (string)$this->request->getPost('reason') ?: 'adjustment'
            );
            return redirect()->to(site_url('ingredients'))->with('success','Stock updated.');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('ingredients'))->with('error',$e->getMessage());
        }
    }

    public function movements() {
        $db = \Config\Database::connect();
        $type = trim((string) $this->request->getGet('type'));

        $builder = $db->table('stock_movements')
            ->select('stock_movements.*, ingredients.name as ingredient_name, units.abbreviation as unit_abbr, users.name as user_name')
            ->join('ingredients','ingredients.id = stock_movements.ingredient_id','left')
            ->join('units','units.id = ingredients.unit_id','left')
            ->join('users','users.id = stock_movements.created_by','left');

        if ($type === 'waste') {
            $builder->groupStart()
                ->like('stock_movements.type', 'waste', 'after')
                ->orLike('stock_movements.type', 'spoilage', 'after')
                ->orLike('stock_movements.type', 'expired', 'after')
                ->orLike('stock_movements.type', 'damaged', 'after')
            ->groupEnd();
        } elseif ($type === 'sale') {
            $builder->where('stock_movements.type', 'sale_deduction');
        } elseif ($type === 'purchase') {
            $builder->where('stock_movements.type', 'purchase_in');
        } elseif ($type === 'adjustment') {
            $builder->groupStart()
                ->where('stock_movements.type', 'adjustment_in')
                ->orWhere('stock_movements.type', 'adjustment_out')
            ->groupEnd();
        } elseif ($type === 'void') {
            $builder->where('stock_movements.type', 'void_return');
        }

        $rows = $builder->orderBy('stock_movements.created_at','DESC')->limit(200)->get()->getResultArray();

        $wasteRows = $db->table('stock_movements')
            ->select('COUNT(*) as cnt, COALESCE(SUM(quantity * COALESCE(unit_cost,0)),0) as cost')
            ->groupStart()
                ->like('type', 'waste', 'after')
                ->orLike('type', 'spoilage', 'after')
                ->orLike('type', 'expired', 'after')
                ->orLike('type', 'damaged', 'after')
            ->groupEnd()
            ->get()->getRowArray();

        return view('inventory/movements', [
            'title'=>'Stock Movements','pageTitle'=>'Stock Movements','pageSubtitle'=>'History of ingredient stock ins, deductions, adjustments, and waste.',
            'movements'=>$rows,
            'filterType' => $type,
            'wasteSummary' => $wasteRows,
        ]);
    }

    public function storeUnit() {
        $name = trim((string)$this->request->getPost('name'));
        $abbr = trim((string)$this->request->getPost('abbreviation'));
        if ($name==='' || $abbr==='') return redirect()->back()->with('error','Unit name and abbreviation are required.');
        $m = new UnitModel();
        if ($m->where('name',$name)->first()) return redirect()->back()->with('error','Unit already exists.');
        $m->insert(['name'=>$name,'abbreviation'=>$abbr]);
        return redirect()->to(site_url('ingredients'))->with('success','Unit added.');
    }
}
