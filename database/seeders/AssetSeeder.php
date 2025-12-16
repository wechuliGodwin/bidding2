<?php

namespace Database\Seeders;

use App\Models\Asset;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $assets = [
            ['name' => 'WOODEN DOOR', 'size' => '80.5 BY 34', 'quantity' => 2, 'category' => 'WOOD'],
            ['name' => 'WOODEN DOOR', 'size' => '81 BY 23', 'quantity' => 1, 'category' => 'WOOD'],
            ['name' => 'WOODEN DOOR', 'size' => '81 BY 32', 'quantity' => 1, 'category' => 'WOOD'],
            ['name' => 'WOODEN CABINET', 'size' => '74 BY 47.5 BY 25', 'quantity' => 4, 'category' => 'WOOD'],
            ['name' => 'WOODEN SHELF', 'size' => '96 BY 36 BY 24', 'quantity' => 3, 'category' => 'WOOD'],
            ['name' => 'WOODEN CABINET', 'size' => '31 BY 22.5 BY 24', 'quantity' => 1, 'category' => 'WOOD'],
            ['name' => 'WOODEN CABINET', 'size' => '25 BY 28 BY 17.5', 'quantity' => 2, 'category' => 'WOOD'],
            ['name' => 'WOODEN TABLE', 'size' => '42 BY 22 BY 30', 'quantity' => 1, 'category' => 'WOOD'],
            ['name' => 'WOODEN TABLE', 'size' => '71 BY 35 BY 29.5', 'quantity' => 1, 'category' => 'WOOD'],
            ['name' => 'WOODEN BENCH', 'size' => '96 BY 21', 'quantity' => 2, 'category' => 'WOOD'],
            ['name' => 'WOODEN EXAMINATION BEDS', 'size' => '72 BY 22 BY 28', 'quantity' => 4, 'category' => 'WOOD'],
            ['name' => 'WOODEN SOFA FRAME', 'size' => '83 BY 34 BY 24', 'quantity' => 2, 'category' => 'WOOD'],
            ['name' => 'WOODEN WINDOW FRAME (Reinforced with twisted bars)', 'size' => '43 BY 40', 'quantity' => 3, 'category' => 'WOOD/METAL'],

            ['name' => 'METALLIC CABINET', 'size' => '29 BY 27 BY 18', 'quantity' => 2, 'category' => 'METAL'],
            ['name' => 'METALLIC TROLLEY (With wooden partitions)', 'size' => '33 BY 35 BY 18', 'quantity' => 4, 'category' => 'METAL'],
            ['name' => 'METALLIC CABINET', 'size' => '52 BY 24 BY 18', 'quantity' => 1, 'category' => 'METAL'],
            ['name' => 'METALLIC CABINET', 'size' => '52 BY 18 BY 17', 'quantity' => 1, 'category' => 'METAL'],
            ['name' => 'METALLIC TROLLEY', 'size' => '45 BY 25 BY 31', 'quantity' => 1, 'category' => 'METAL'],
            ['name' => 'METALLIC WINDOW', 'size' => '68 BY 33.5', 'quantity' => 2, 'category' => 'METAL'],
            ['name' => 'METALLIC GRILL', 'size' => '66 BY 38', 'quantity' => 1, 'category' => 'METAL'],
            ['name' => 'METALLIC GRILL', 'size' => '70 BY 30', 'quantity' => 1, 'category' => 'METAL'],
            ['name' => 'METALLIC DOOR FRAME', 'size' => '111 BY 35', 'quantity' => 1, 'category' => 'METAL'],
            ['name' => 'METALLIC DOOR FRAME', 'size' => '111 BY 59', 'quantity' => 1, 'category' => 'METAL'],
            ['name' => 'METALLIC SIGNBOARD', 'size' => '74 BY 62', 'quantity' => 1, 'category' => 'METAL'],

            ['name' => 'PLASTIC CABINET', 'size' => '30 BY 19 BY 18', 'quantity' => 3, 'category' => 'PLASTIC'],
            ['name' => 'GI PIPE 1 INCH', 'size' => '6 FEET', 'quantity' => 8, 'category' => 'METAL'],
            ['name' => 'BOILERS', 'size' => null, 'quantity' => 2, 'category' => 'KITCHEN'],
            ['name' => 'TEA URN', 'size' => null, 'quantity' => 3, 'category' => 'KITCHEN'],
            ['name' => 'SUFURIA', 'size' => '140 LITRES', 'quantity' => 2, 'category' => 'KITCHEN'],
            ['name' => 'SUFURIA', 'size' => 'SMALL', 'quantity' => 8, 'category' => 'KITCHEN'],
            ['name' => 'COOKER MEKO', 'size' => '6KG', 'quantity' => 1, 'category' => 'KITCHEN'],
            ['name' => 'PAN', 'size' => null, 'quantity' => 2, 'category' => 'KITCHEN'],
            ['name' => 'KITCHEN HOOD', 'size' => '64 BY 32 BY 16', 'quantity' => 1, 'category' => 'KITCHEN'],
            ['name' => 'USED OIL', 'size' => '80 LITRES', 'quantity' => 1, 'category' => 'KITCHEN'],

            ['name' => 'ADULT WEIGHING SCALE', 'size' => null, 'quantity' => 2, 'category' => 'MEDICAL'],
            ['name' => 'PATIENT BEDS - METALLIC', 'size' => null, 'quantity' => 7, 'category' => 'MEDICAL'],

            ['name' => 'IRON SHEET', 'size' => 'ASSORTED', 'quantity' => 1, 'category' => 'BUILDING'],
            ['name' => 'TIMBER', 'size' => 'ASSORTED', 'quantity' => 1, 'category' => 'BUILDING'],
            ['name' => 'SCRAP METAL', 'size' => 'ASSORTED', 'quantity' => 1, 'category' => 'BUILDING'],
            ['name' => 'WAITING BENCH', 'size' => '3 SEATER', 'quantity' => 4, 'category' => 'FURNITURE'],
            ['name' => 'OFFICE CHAIRS', 'size' => 'ASSORTED', 'quantity' => 1, 'category' => 'FURNITURE'],
            ['name' => 'WHEEL CHAIR', 'size' => null, 'quantity' => 7, 'category' => 'MEDICAL'],
            ['name' => 'PVC GUTTERS', 'size' => 'ASSORTED', 'quantity' => 1, 'category' => 'BUILDING'],
            ['name' => 'GAS COOKER', 'size' => '2 BURNER', 'quantity' => 6, 'category' => 'KITCHEN'],
            ['name' => 'AIR FILTERS', 'size' => null, 'quantity' => 8, 'category' => 'MECHANICAL'],
            ['name' => 'GENERATOR', 'size' => '6KVA', 'quantity' => 1, 'category' => 'MECHANICAL'],
            ['name' => 'TYRE', 'size' => 'R15', 'quantity' => 5, 'category' => 'VEHICLE'],
            ['name' => 'CANVAS', 'size' => null, 'quantity' => 1, 'category' => 'VEHICLE'],
            ['name' => 'VEHICLE SEATS', 'size' => null, 'quantity' => 5, 'category' => 'VEHICLE'],
            ['name' => 'CEILING LIGHT (FAULTY)', 'size' => 'ASSORTED', 'quantity' => 1, 'category' => 'ELECTRICAL'],
            ['name' => 'BATH TUB', 'size' => null, 'quantity' => 1, 'category' => 'PLUMBING'],
            ['name' => 'WINDOW GLASS', 'size' => 'ASSORTED', 'quantity' => 1, 'category' => 'BUILDING'],
            ['name' => 'CERAMICS (SINKS, URINALS, TOILETS AND CISTERNS)', 'size' => 'ASSORTED', 'quantity' => 1, 'category' => 'PLUMBING'],

            ['name' => 'UPS', 'size' => null, 'quantity' => 42, 'category' => 'IT'],
            ['name' => 'KEYBOARDS', 'size' => null, 'quantity' => 40, 'category' => 'IT'],
            ['name' => 'CPU', 'size' => null, 'quantity' => 20, 'category' => 'IT'],
            ['name' => 'MONITOR', 'size' => null, 'quantity' => 45, 'category' => 'IT'],
            ['name' => 'PRINTER', 'size' => null, 'quantity' => 4, 'category' => 'IT'],
            ['name' => 'ACCESS POINT', 'size' => null, 'quantity' => 2, 'category' => 'IT'],
            ['name' => 'MIKROTIC FIREWALL', 'size' => null, 'quantity' => 1, 'category' => 'IT'],
            ['name' => 'TYPE WRITTER', 'size' => null, 'quantity' => 1, 'category' => 'IT'],
        ];

        foreach ($assets as $data) {
            Asset::create($data);
        }
    }
}