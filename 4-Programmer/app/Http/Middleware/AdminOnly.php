<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOnly {
    public function handle(Request $r, Closure $next) {
        return Auth::check() ? $next($r) : redirect()->guest(route('admin.login'));
    }
}
