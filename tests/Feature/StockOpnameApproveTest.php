<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Role;
use App\Models\User;
use App\Models\Item;
use App\Models\StockBatch;
use App\Models\StockOpname;
use App\Models\StockMovement;
use App\Models\StockAudit;

class StockOpnameApproveTest extends TestCase
{
    use RefreshDatabase;

    public function test_kepala_gudang_bisa_approve_opname_dan_mencatat_audit()
    {
        // Buat roles dan users
        $roleUser = Role::create(['name' => 'user', 'display_name' => 'User']);
        $roleManager = Role::create(['name' => 'kepala_gudang', 'display_name' => 'Kepala Gudang']);

        $staff = User::factory()->create(['role_id' => $roleUser->id]);
        $manager = User::factory()->create(['role_id' => $roleManager->id]);

        // Buat item dan batch awal
        $item = Item::create([
            'nama_barang' => 'Produk Test',
            'kode_barang' => 'TEST-01',
            'barcode' => '123456',
            'satuan' => 'pcs',
            'supplier' => 'Supplier A',
        ]);

        StockBatch::create([
            'item_id' => $item->id,
            'quantity' => 10,
            'quantity_remaining' => 10,
            'expiry_date' => null,
            'user_id' => $staff->id,
        ]);

        $systemQty = $item->getCurrentStock();

        // Staff membuat opname dan submit
        $opname = StockOpname::create([
            'item_id' => $item->id,
            'user_id' => $staff->id,
            'system_qty' => $systemQty,
            'physical_qty' => $systemQty + 5,
            'status' => 'submitted',
        ]);

        // Manager approve
        $response = $this->actingAs($manager)->post(route('stok-opname.approve', $opname));
        $response->assertRedirect(route('stok-opname.index'));

        // Assertions: movement created
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'reference_type' => 'opname',
            'reference_id' => $opname->id,
        ]);

        // Audit created
        $this->assertDatabaseHas('stock_audits', [
            'item_id' => $item->id,
            'opname_id' => $opname->id,
            'action' => 'approved',
        ]);

        // Opname status updated
        $this->assertDatabaseHas('stock_opnames', [
            'id' => $opname->id,
            'status' => 'approved',
        ]);
    }
}
