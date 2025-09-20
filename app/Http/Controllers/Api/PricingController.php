<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PricingController extends Controller
{
    public function calculate(Request $request)
    {
        $sizeId   = $request->input('size_id');
        $productId = $request->input('product_id');

        if (!$sizeId) return response()->json(['error' => 'size_id required'], 400);

        $size = DB::table('sizes')->where('id', $sizeId)->first();
        if (!$size) return response()->json(['error' => 'invalid size_id'], 400);

        $supportedKeys = ['paper_id','laminate_id','chassis_id','frame_id'];

        // 1) قوانین قیمت
        $ruleQuery = DB::table('price_rules')->where('size_id', $sizeId);
        foreach ($supportedKeys as $k) {
            if ($request->filled($k)) $ruleQuery->where($k, $request->input($k));
        }
        $rule = $ruleQuery->first();

        // جزئیات انتخاب‌ها
        $selectedOptions = [];
        foreach ($supportedKeys as $k) {
            if ($request->filled($k)) {
                $ov = DB::table('option_values')
                    ->where('id', $request->input($k))
                    ->first();
                if ($ov) {
                    $selectedOptions[] = [
                        'option_name' => DB::table('options')->where('id',$ov->option_id)->value('name'),
                        'value_name'  => $ov->value,
                        'extra_price' => (int) $ov->extra_price
                    ];
                }
            }
        }

        if ($rule) {
            return response()->json([
                'price'   => (int) $rule->final_price,
                'method'  => 'rule',
                'size'    => $size->label,
                'base_price' => (int) $size->base_price,
                'options' => $selectedOptions
            ]);
        }

        // 2) محاسبه عادی
        $extra = collect($selectedOptions)->sum('extra_price');
        return response()->json([
            'price'      => (int)$size->base_price + $extra,
            'method'     => 'calculated',
            'size'       => $size->label,
            'base_price' => (int)$size->base_price,
            'options'    => $selectedOptions
        ]);
    }

}
