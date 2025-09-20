<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $productId = DB::table('products')->insertGetId([
            'name' => 'چاپ عکس',
            'description' => 'محصول چاپ تصویر',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Size image_size
        $size_1 = DB::table('sizes')->insertGetId([
            'product_id' => $productId,
            'width' => 0,
            'height' => 0,
            'base_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_1015 = DB::table('options')->insertGetId([
            'name' => '1015',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1015_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1015,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1015_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1015,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1015_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1015,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1015_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1015,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_1318 = DB::table('options')->insertGetId([
            'name' => '1318',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1318_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1318,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1318_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1318,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1318_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1318,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1318_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1318,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_1520 = DB::table('options')->insertGetId([
            'name' => '1520',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1520_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1520,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1520_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1520,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1520_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1520,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_1520_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_1520,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_2030 = DB::table('options')->insertGetId([
            'name' => '2030',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_2030_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_2030,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_2030_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_2030,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_2030_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_2030,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_2030_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_2030,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_2430 = DB::table('options')->insertGetId([
            'name' => '2430',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_2430_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_2430,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_2430_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_2430,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_2430_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_2430,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_2430_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_2430,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_3030 = DB::table('options')->insertGetId([
            'name' => '3030',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3030_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3030,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3030_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3030,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3030_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3030,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3030_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3030,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_3040 = DB::table('options')->insertGetId([
            'name' => '3040',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3040_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3040,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3040_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3040,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3040_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3040,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3040_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3040,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_3045 = DB::table('options')->insertGetId([
            'name' => '3045',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3045_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3045,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3045_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3045,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3045_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3045,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3045_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3045,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_3050 = DB::table('options')->insertGetId([
            'name' => '3050',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3050_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3050,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3050_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3050,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3050_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3050,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3050_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3050,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_3060 = DB::table('options')->insertGetId([
            'name' => '3060',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3060_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3060,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3060_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3060,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3060_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3060,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3060_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3060,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_3080 = DB::table('options')->insertGetId([
            'name' => '3080',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3080_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3080,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3080_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3080,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3080_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3080,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3080_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3080,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_3090 = DB::table('options')->insertGetId([
            'name' => '3090',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3090_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3090,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3090_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3090,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3090_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3090,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_3090_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_3090,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_4050 = DB::table('options')->insertGetId([
            'name' => '4050',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_4050_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_4050,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_4050_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_4050,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_4050_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_4050,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_4050_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_4050,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_4060 = DB::table('options')->insertGetId([
            'name' => '4060',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_4060_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_4060,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_4060_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_4060,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_4060_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_4060,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_4060_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_4060,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_5060 = DB::table('options')->insertGetId([
            'name' => '5060',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5060_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5060,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5060_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5060,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5060_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5060,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5060_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5060,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_5070 = DB::table('options')->insertGetId([
            'name' => '5070',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5070_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5070,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5070_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5070,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5070_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5070,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5070_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5070,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_5075 = DB::table('options')->insertGetId([
            'name' => '5075',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5075_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5075,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5075_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5075,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5075_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5075,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5075_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5075,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_5080 = DB::table('options')->insertGetId([
            'name' => '5080',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5080_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5080,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5080_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5080,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5080_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5080,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_5080_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_5080,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_6080 = DB::table('options')->insertGetId([
            'name' => '6080',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_6080_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_6080,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_6080_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_6080,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_6080_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_6080,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_6080_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_6080,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_6090 = DB::table('options')->insertGetId([
            'name' => '6090',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_6090_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_6090,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_6090_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_6090,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_6090_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_6090,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_6090_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_6090,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_70100 = DB::table('options')->insertGetId([
            'name' => '70100',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_70100_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_70100,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_70100_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_70100,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_70100_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_70100,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_70100_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_70100,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_70120 = DB::table('options')->insertGetId([
            'name' => '70120',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_70120_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_70120,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_70120_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_70120,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_70120_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_70120,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_70120_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_70120,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_90120 = DB::table('options')->insertGetId([
            'name' => '90120',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_90120_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_90120,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_90120_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_90120,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_90120_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_90120,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_90120_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_90120,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_100100 = DB::table('options')->insertGetId([
            'name' => '100100',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100100_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100100,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100100_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100100,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100100_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100100,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100100_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100100,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_100150 = DB::table('options')->insertGetId([
            'name' => '100150',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100150_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100150,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100150_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100150,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100150_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100150,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100150_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100150,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $opt_100200 = DB::table('options')->insertGetId([
            'name' => '100200',
            'type' => 'select',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100200_Paper_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100200,
            'name' => 'Paper_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100200_with_laminate = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100200,
            'name' => 'with_laminate',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100200_Chassis_type = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100200,
            'name' => 'Chassis_type',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $val_100200_frame = DB::table('option_values')->insertGetId([
            'option_id' => $opt_100200,
            'name' => 'frame',
            'extra_price' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
}
