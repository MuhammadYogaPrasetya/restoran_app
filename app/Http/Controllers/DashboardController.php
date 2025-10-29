<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // bisa kirim role ke view
        return view('dashboard', [
            'role' => $user->role,
            'user' => $user
        ]);
    }
}
