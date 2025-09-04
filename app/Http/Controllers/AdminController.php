<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        return redirect()->route('admin.users.index');
    }

    /**
     * Display the admin dashboard overview.
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $adminUsers = User::where('role', 'admin')->count();
        $regularUsers = User::where('role', 'user')->count();
        
        return view('admin.dashboard', compact('totalUsers', 'totalProducts', 'adminUsers', 'regularUsers'));
    }
}
