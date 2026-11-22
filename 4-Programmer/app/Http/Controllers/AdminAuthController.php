<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller {
    public function form() { return Auth::check() ? redirect()->route('admin.pemesanan') : view('admin.login'); }
    public function login(Request $r) {
        $c = $r->validate(['username' => 'required', 'password' => 'required']);
        if (Auth::attempt($c)) { $r->session()->regenerate(); return redirect()->intended(route('admin.pemesanan')); }
        return back()->withInput($r->only('username'))->with('gagal', true);
    }
    public function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
