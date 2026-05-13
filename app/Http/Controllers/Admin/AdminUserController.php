<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    // List all admins
    public function index()
    {
        $admins = Admin::latest()->get();
        return view('admin.admins.index', compact('admins'));
    }

    // Create new admin
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email',
            'password' => 'required|min:6',
        ]);

        Admin::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Admin created successfully!');
    }

    // Delete admin
    public function destroy(Admin $admin)
    {
        // Prevent deleting yourself
        if ($admin->id === session('admin_id')) {
            return back()->with('error', 'You cannot delete your own account!');
        }

        $admin->delete();
        return back()->with('success', 'Admin deleted successfully!');
    }
}