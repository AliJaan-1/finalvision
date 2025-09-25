<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fabric;
use Carbon\Carbon;

class FabricSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fabrics = [
            [
                'wo_number' => 'WO-001',
                'qty' => 50,
                'fabric_desc' => 'Premium Silk Fabric',
                'color' => 'Red',
                'category' => 'fnbridal',
                'description' => 'Bridal collection fabric',
                'design_stitch' => 'Embroidered',
                'per_yd_panel' => 2.5,
                'rate' => 1500,
                'total_amount_unit5' => 75000,
                'total_panel' => 20,
                'delivery_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'gate_pass' => 'GP-001',
                'type' => 'premium',
            ],
            [
                'wo_number' => 'WO-002',
                'qty' => 30,
                'fabric_desc' => 'Cotton Blend',
                'color' => 'Blue',
                'category' => 'fnpret',
                'description' => 'Pret collection fabric',
                'design_stitch' => 'Printed',
                'per_yd_panel' => 2.0,
                'rate' => 800,
                'total_amount_unit5' => 24000,
                'total_panel' => 15,
                'delivery_date' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'gate_pass' => 'GP-002',
                'type' => 'standard',
            ],
            [
                'wo_number' => 'WO-003',
                'qty' => 40,
                'fabric_desc' => 'Chiffon Material',
                'color' => 'Pink',
                'category' => 'hnpret',
                'description' => 'Pret collection fabric',
                'design_stitch' => 'Plain',
                'per_yd_panel' => 1.8,
                'rate' => 1200,
                'total_amount_unit5' => 48000,
                'total_panel' => 22,
                'delivery_date' => Carbon::now()->subDays(1)->format('Y-m-d'),
                'gate_pass' => 'GP-003',
                'type' => 'premium',
            ],
            [
                'wo_number' => 'WO-004',
                'qty' => 25,
                'fabric_desc' => 'Designer Fabric',
                'color' => 'Green',
                'category' => 'fnbridal',
                'description' => 'Bridal special collection',
                'design_stitch' => 'Hand-worked',
                'per_yd_panel' => 3.0,
                'rate' => 2000,
                'total_amount_unit5' => 50000,
                'total_panel' => 8,
                'delivery_date' => Carbon::now()->subDays(7)->format('Y-m-d'),
                'gate_pass' => 'GP-004',
                'type' => 'luxury',
            ],
            [
                'wo_number' => 'WO-005',
                'qty' => 35,
                'fabric_desc' => 'Casual Wear Fabric',
                'color' => 'Black',
                'category' => 'fn',
                'description' => 'Casual pret wear',
                'design_stitch' => 'Basic',
                'per_yd_panel' => 1.5,
                'rate' => 600,
                'total_amount_unit5' => 21000,
                'total_panel' => 23,
                'delivery_date' => Carbon::now()->subDays(2)->format('Y-m-d'),
                'gate_pass' => 'GP-005',
                'type' => 'standard',
            ],
            [
                'wo_number' => 'WO-006',
                'qty' => 45,
                'fabric_desc' => 'Evening Wear',
                'color' => 'Purple',
                'category' => 'hn',
                'description' => 'Evening collection',
                'design_stitch' => 'Embellished',
                'per_yd_panel' => 2.2,
                'rate' => 1800,
                'total_amount_unit5' => 81000,
                'total_panel' => 20,
                'delivery_date' => Carbon::now()->subDays(4)->format('Y-m-d'),
                'gate_pass' => 'GP-006',
                'type' => 'premium',
            ],
        ];

        foreach ($fabrics as $fabric) {
            Fabric::create($fabric);
        }
    }
}
