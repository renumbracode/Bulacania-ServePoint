<?php
namespace App\Models;
use CodeIgniter\Model;
class IngredientModel extends Model {
    protected $table='ingredients'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['name','unit_id','current_stock','reorder_level','cost_per_unit','is_active'];
    protected $useTimestamps=true;
    public function getWithUnit() {
        return $this->select('ingredients.*, units.name as unit_name, units.abbreviation as unit_abbr')
            ->join('units','units.id = ingredients.unit_id','left')
            ->orderBy('ingredients.name','ASC')->findAll();
    }
}
