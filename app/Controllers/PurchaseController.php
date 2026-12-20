<?php
namespace App\Controllers;
use App\Models\IngredientModel;
use App\Models\PurchaseItemModel;
use App\Models\PurchaseModel;
use App\Models\SupplierModel;
use App\Services\InventoryService;

class PurchaseController extends BaseController {
    public function index() {
        $db = \Config\Database::connect();
        $rows = $db->table('purchases')
            ->select('purchases.*, suppliers.name as supplier_name, users.name as created_by_name')
            ->join('suppliers','suppliers.id = purchases.supplier_id','left')
            ->join('users','users.id = purchases.created_by','left')
            ->orderBy('purchases.purchase_date','DESC')->orderBy('purchases.id','DESC')
            ->limit(100)->get()->getResultArray();
        return view('inventory/purchases', [
            'title'=>'Purchases','pageTitle'=>'Purchases / Stock-In','pageSubtitle'=>'Record ingredient purchases and stock batches.',
            'purchases'=>$rows,
        ]);
    }

    public function create() {
        return view('inventory/purchase_form', [
            'title'=>'Record Purchase','pageTitle'=>'Record Purchase','pageSubtitle'=>'Add purchased ingredients to stock.',
            'suppliers'=>(new SupplierModel())->where('is_active',1)->orderBy('name','ASC')->findAll(),
            'ingredients'=>(new IngredientModel())->getWithUnit(),
        ]);
    }

    public function store() {
        $itemsJson = (string)$this->request->getPost('items_json');
        $items = json_decode($itemsJson, true);
        if (!is_array($items) || empty($items)) {
            return redirect()->back()->withInput()->with('error','Add at least one purchase item.');
        }
        try {
            $id = (new InventoryService())->recordPurchase([
                'supplier_id'=>$this->request->getPost('supplier_id') ?: null,
                'reference_no'=>$this->request->getPost('reference_no'),
                'purchase_date'=>$this->request->getPost('purchase_date') ?: date('Y-m-d'),
                'notes'=>$this->request->getPost('notes'),
                'items'=>$items,
            ], (int)session('user_id'));
            return redirect()->to(site_url('purchases/'.$id))->with('success','Purchase recorded and stock updated.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error',$e->getMessage());
        }
    }

    public function show($id) {
        $db = \Config\Database::connect();
        $purchase = $db->table('purchases')
            ->select('purchases.*, suppliers.name as supplier_name, users.name as created_by_name')
            ->join('suppliers','suppliers.id = purchases.supplier_id','left')
            ->join('users','users.id = purchases.created_by','left')
            ->where('purchases.id',(int)$id)->get()->getRowArray();
        if (!$purchase) return redirect()->to(site_url('purchases'))->with('error','Purchase not found.');
        $items = $db->table('purchase_items')
            ->select('purchase_items.*, ingredients.name as ingredient_name, units.abbreviation as unit_abbr')
            ->join('ingredients','ingredients.id = purchase_items.ingredient_id','left')
            ->join('units','units.id = ingredients.unit_id','left')
            ->where('purchase_items.purchase_id',(int)$id)->get()->getResultArray();
        return view('inventory/purchase_show', [
            'title'=>'Purchase #'.$id,'pageTitle'=>'Purchase Details','pageSubtitle'=>'Stock-in record.',
            'purchase'=>$purchase,'items'=>$items,
        ]);
    }
}
