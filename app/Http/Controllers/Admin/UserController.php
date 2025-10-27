<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // Lưu ý: middleware được khai báo trong routes hoặc lớp cha Controller

    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone_number' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'gender' => 'nullable|in:male,female',
            'birthday' => 'nullable|date',
            'role' => 'required|in:customer,admin',
            'bank_name' => 'nullable|string|max:255',
            'user_bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255',
        ]);

        $data = $request->only([
            'name',
            'email',
            'phone_number',
            'gender',
            'birthday',
            'role',
            'bank_name',
            'user_bank_name',
            'bank_account'
        ]);
        $data['password'] = Hash::make($request->password);
        $data['status'] = 'active';
        $data['loyalty_points'] = 0;
        $data['is_change_password'] = 0;

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $avatarPath;
        }

        if (User::where('phone_number', $request->phone_number)->exists()) {
            return back()->withErrors(['phone_number' => 'Số điện thoại đã tồn tại.'])->withInput();
        }

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Tạo tài khoản thành công');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone_number' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|max:2048',
            'gender' => 'nullable|in:male,female',
            'birthday' => 'nullable|date',
            'role' => 'required|in:customer,admin',
            'bank_name' => 'nullable|string|max:255',
            'user_bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Cập nhật người dùng thành công');
    }

    public function locked()
    {
        $users = User::where('status', 'locked')->get();
        return view('admin.users.locked', compact('users'));
    }

   public function showLockForm(User $user)
{
    return view('admin.users.lock_form', compact('user'));
}

    public function lock(Request $request, User $user)
    {
        $request->validate([
            'reason_lock' => 'required|string|max:255',
        ]);

        $user->status = 'locked';
        $user->reason_lock = $request->reason_lock;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Tài khoản đã bị khóa.');
    }

    public function unlock($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'active';
        $user->reason_lock = null;
        $user->save();

        return redirect()->route('admin.users.locked')->with('success', 'Đã mở khóa tài khoản.');
    }

    public function sendOtp(User $user)
    {
        if ($user->code_verified_at && Carbon::now()->diffInSeconds($user->code_verified_at) < 60) {
            return redirect()->back()->with('error', 'Vui lòng chờ 1 phút để gửi lại mã OTP.');
        }

        $otp = rand(100000, 999999);
        $user->code_verified_email = $otp;
        $user->code_verified_at = Carbon::now();
        $user->save();

        try {
            Mail::raw("Mã xác thực của bạn là: $otp", function ($message) use ($user) {
                $message->to($user->email)->subject('Xác thực email');
            });
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gửi email thất bại. Vui lòng thử lại sau.');
        }

        return redirect()->back()->with('success', 'Mã OTP đã được gửi đến email.');
    }

    public function showVerifyForm(User $user)
    {
        return view('admin.users.verify', compact('user'));
    }

    public function verifyEmail(Request $request, User $user)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        if (! $user->code_verified_at || Carbon::now()->diffInMinutes($user->code_verified_at) > 5) {
            return redirect()->back()->with('error', 'Mã OTP đã hết hạn.');
        }

        if ($request->otp != $user->code_verified_email) {
            return redirect()->back()->with('error', 'Mã OTP không chính xác.');
        }

        $user->email_verified_at = Carbon::now();
        $user->code_verified_email = null;
        $user->code_verified_at = null;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Xác thực email thành công.');
    }

    public function verifyNow(User $user)
    {
        $user->email_verified_at = Carbon::now();
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Xác thực email thành công ngay.');
    }
}
