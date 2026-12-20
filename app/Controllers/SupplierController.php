<?php
namespace App\Controllers;
use App\Models\AuditLogModel;
use App\Models\SupplierModel;
class SupplierController extends BaseController {
    public function index() {
        $suppliers = (new SupplierModel())->orderBy('name','ASC')->findAll();
        return view('inventory/suppliers', [
            'title'=>'Suppliers','pageTitle'=>'Suppliers','pageSubtitle'=>'Manage ingredient suppliers.',
            'suppliers'=>$suppliers,
        ]);
    }
    public function store() {
        $name = trim((string)$this->request->getPost('name'));
        if ($name==='') return redirect()->back()->with('error','Supplier name is required.');
        $id = (new SupplierModel())->insert([
            'name'=>$name,
            'contact_person'=>trim((string)$this->request->getPost('contact_person')) ?: null,
            'phone'=>trim((string)$this->request->getPost('phone')) ?: null,
            'address'=>trim((string)$this->request->getPost('address')) ?: null,
            'is_active'=>1,
        ], true);
        (new AuditLogModel())->log(['action'=>'supplier.created','entity_type'=>'supplier','entity_id'=>$id,'description'=>'Supplier created: '.$name]);
        return redirect()->to(site_url('suppliers'))->with('success','Supplier saved.');
    }
    public function update($id) {
        $m = new SupplierModel(); $s = $m->find((int)$id);
        if (!$s) return redirect()->to(site_url('suppliers'))->with('error','Supplier not found.');
        $name = trim((string)$this->request->getPost('name'));
        if ($name==='') return redirect()->back()->with('error','Name is required.');
        $m->update((int)$id, [
            'name'=>$name,
            'contact_person'=>trim((string)$this->request->getPost('contact_person')) ?: null,
            'phone'=>trim((string)$this->request->getPost('phone')) ?: null,
            'address'=>trim((string)$this->request->getPost('address')) ?: null,
            'is_active'=>$this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to(site_url('suppliers'))->with('success','Supplier updated.');
    }
}
