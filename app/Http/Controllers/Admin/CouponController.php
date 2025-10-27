<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\CouponRestriction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Admin\Category;
use App\Models\Admin\Product;
use Illuminate\Support\Str;


class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::with('restriction')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        $allCategories = Category::orderBy('name')->get();
        $allProducts = Product::orderBy('name')->get();

        return view('admin.coupons.create', compact('allCategories', 'allProducts'));
    }

    public function store(Request $request)
    {

        // Validate dữ liệu
        $data = $request->validate([
            'code'               => 'nullable|string|max:50|unique:coupons,code',
            'title'              => 'required|string|max:50',
            'description'        => 'nullable|string|max:255',
            'discount_type'      => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value'     => 'required|numeric|min:0',
            'usage_limit'        => 'nullable|integer|min:0',
            'user_group'         => 'required|array',
            'user_group.*'       => Rule::in(['guest', 'member', 'vip']),
            'is_expired'         => 'nullable', // Không cần strict boolean
            'is_active'          => 'nullable',
            'start_date'         => 'nullable|date',
            'end_date'           => 'nullable|date|after_or_equal:start_date',
            'min_order_value'    => 'nullable|numeric|min:0',
            'max_discount_value' => 'nullable|numeric|min:0',
            'valid_categories'   => 'nullable|array',
            'valid_categories.*' => 'integer|exists:categories,id',
            'valid_products'     => 'nullable|array',
            'valid_products.*'   => 'integer|exists:products,id',
        ]);

        // Chuyển checkbox về 1 hoặc 0
        $data['is_expired'] = $request->has('is_expired') ? 1 : 0;
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        // Tự sinh mã nếu người dùng không nhập
        if (empty($data['code'])) {
            do {
                $generated = strtoupper(Str::random(8));
            } while (Coupon::where('code', $generated)->exists());
            $data['code'] = $generated;
        }

        // Tạo coupon
        $coupon = Coupon::create([
            'code'            => $data['code'],
            'title'           => $data['title'],
            'description'     => $data['description'] ?? '',
            'discount_type'   => $data['discount_type'],
            'discount_value'  => $data['discount_value'],
            'usage_limit'     => $data['usage_limit'] ?? 0,
            'usage_count'     => 0,
            'user_group'      => $data['user_group'], // Laravel tự cast JSON nếu model có casts
            'is_expired'      => $data['is_expired'],
            'is_active'       => $data['is_active'],
            'is_notified'     => 0,
            'start_date'      => $data['start_date'] ?? null,
            'end_date'        => $data['end_date'] ?? null,
        ]);

        // Tạo restriction
        $coupon->restriction()->create([
            'min_order_value'    => $data['min_order_value'] ?? 0,
            'max_discount_value' => $data['max_discount_value'] ?? 0,
            'valid_categories'   => json_encode($data['valid_categories'] ?? []),
            'valid_products'     => json_encode($data['valid_products'] ?? []),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Tạo mã giảm giá thành công!');
    }




    public function edit(Coupon $coupon)
{
    // Lấy danh sách Category và Product
    $allCategories = Category::orderBy('name')->get();
    $allProducts   = Product::orderBy('name')->get();

    // Lấy restriction nếu có
    $restriction = $coupon->restriction;

    return view('admin.coupons.edit', compact('coupon', 'allCategories', 'allProducts', 'restriction'));
}

public function update(Request $request, Coupon $coupon)
{
    $data = $request->validate([
        'code'               => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($coupon->id)],
        'title'              => 'required|string|max:50',
        'description'        => 'nullable|string|max:255',
        'discount_type'      => ['required', Rule::in(['percent', 'fixed'])],
        'discount_value'     => 'required|numeric|min:0',
        'usage_limit'        => 'nullable|integer|min:0',
        'user_group'         => 'required|array',
        'user_group.*'       => Rule::in(['guest', 'member', 'vip']),
        'start_date'         => 'nullable|date',
        'end_date'           => 'nullable|date|after_or_equal:start_date',
        'min_order_value'    => 'nullable|numeric|min:0',
        'max_discount_value' => 'nullable|numeric|min:0',
        'valid_categories'   => 'nullable|array',
        'valid_categories.*' => 'integer|exists:categories,id',
        'valid_products'     => 'nullable|array',
        'valid_products.*'   => 'integer|exists:products,id',
    ]);

    // Xử lý checkbox
    $data['is_expired'] = $request->has('is_expired') ? 1 : 0;
    $data['is_active']  = $request->has('is_active')  ? 1 : 0;

    // Cập nhật coupon
    $coupon->update([
        'code'           => $data['code'],
        'title'          => $data['title'],
        'description'    => $data['description'] ?? '',
        'discount_type'  => $data['discount_type'],
        'discount_value' => $data['discount_value'],
        'usage_limit'    => $data['usage_limit'] ?? 0,
        'user_group'     => $data['user_group'], // Laravel sẽ tự cast về JSON
        'is_expired'     => $data['is_expired'],
        'is_active'      => $data['is_active'],
        'is_notified'    => $coupon->is_notified,
        'start_date'     => $data['start_date'] ?? null,
        'end_date'       => $data['end_date'] ?? null,
    ]);

    // Cập nhật restriction
    $coupon->restriction()->updateOrCreate(
        ['coupon_id' => $coupon->id],
        [
            'min_order_value'    => $data['min_order_value'] ?? 0,
            'max_discount_value' => $data['max_discount_value'] ?? 0,
            'valid_categories'   => json_encode($data['valid_categories'] ?? []),
            'valid_products'     => json_encode($data['valid_products'] ?? []),
        ]
    );

    return redirect()->route('admin.coupons.index')->with('success', 'Cập nhật mã giảm giá thành công!');
}

public function destroy(Coupon $coupon)
{
    $coupon->delete();
    return redirect()->route('admin.coupons.index')->with('success', 'Xóa mã giảm giá thành công!');
}

}
