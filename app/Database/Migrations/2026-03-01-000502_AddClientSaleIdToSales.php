<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class AddClientSaleIdToSales extends Migration {
    public function up(): void {
        $this->forge->addColumn('sales', [
            'client_sale_id' => ['type'=>'VARCHAR','constraint'=>64,'null'=>true,'after'=>'sale_number'],
        ]);
        $this->db->query('CREATE UNIQUE INDEX sales_client_sale_id_unique ON sales (client_sale_id)');
    }
    public function down(): void {
        $this->forge->dropKey('sales', 'sales_client_sale_id_unique');
        $this->forge->dropColumn('sales', 'client_sale_id');
    }
}
