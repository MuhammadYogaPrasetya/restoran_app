<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if (!$user) return redirect('/login');
        if (!in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses.');
        }
        return $next($request);
    }
}
