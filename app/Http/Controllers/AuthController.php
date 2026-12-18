<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SinhVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('user_role') === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if (session('user_role') === 'student') {
            return redirect()->route('student.dang-ky.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'tai_khoan' => 'required|string',
            'mat_khau'  => 'required|string',
        ]);

        $tk = trim($request->tai_khoan);
        $mk = $request->mat_khau;

        // 1. Kiểm tra tài khoản Admin (bảng users theo email hoặc name)
        $admin = User::where('email', $tk)->orWhere('name', $tk)->first();
        if ($admin && Hash::check($mk, $admin->password)) {
            $request->session()->regenerate();
            session([
                'user_role' => 'admin',
                'user_id'   => $admin->id,
                'user_name' => $admin->name,
            ]);
            return redirect()->route('admin.dashboard');
        }

        // 2. Kiểm tra tài khoản Sinh viên (bảng sinh_vien theo ma_sinh_vien hoặc email)
        $sv = SinhVien::where('ma_sinh_vien', $tk)->first();
        if ($sv) {
            // Hỗ trợ mật khẩu đã hash trong DB, hoặc mặc định bằng chính mã sinh viên nếu chưa đổi MK
            $hopLe = !empty($sv->mat_khau)
                ? (Hash::check($mk, $sv->mat_khau) || $mk === $sv->mat_khau)
                : ($mk === $sv->ma_sinh_vien);

            if ($hopLe) {
                $request->session()->regenerate();
                session([
                    'user_role'    => 'student',
                    'ma_sinh_vien' => $sv->ma_sinh_vien,
                    'user_name'    => $sv->ho_ten,
                ]);
                return redirect()->route('student.dang-ky.index');
            }
        }

        return back()->withInput()->withErrors('Tài khoản hoặc mật khẩu không chính xác!');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}