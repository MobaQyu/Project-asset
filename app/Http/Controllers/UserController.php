<?php
// File: app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * MENAMPILKAN SEMUA USER
     */
    public function index()
    {
        // Data dummy (nanti diganti dengan database)
        $users = [
            [
                'id' => 1,
                'user_id' => 'USR001',
                'name' => 'John Doe',
                'email' => 'john.doe@company.com',
                'role' => 'Administrator',
                'department' => 'IT'
            ],
            [
                'id' => 2,
                'user_id' => 'USR002',
                'name' => 'Jane Smith', 
                'email' => 'jane.smith@company.com',
                'role' => 'Manager',
                'department' => 'Sales'
            ]
        ];

        return view('user.index', ['users' => $users]);
    }

    /**
     * MENAMPILKAN FORM TAMBAH USER
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * MENYIMPAN USER BARU
     */
    public function store(Request $request)
    {
        // 1. VALIDASI DATA
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|string',
            'department' => 'required|string',
            'password' => 'required|min:6'
        ]);

        // 2. PROSES SIMPAN KE DATABASE
        // $user = new User();
        // $user->name = $request->name;
        // $user->email = $request->email;
        // $user->role = $request->role;
        // $user->department = $request->department;
        // $user->password = bcrypt($request->password);
        // $user->save();

        // 3. REDIRECT KE HALAMAN USER
        return redirect()->route('user.index')
                         ->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * MENAMPILKAN FORM EDIT USER
     */
    public function edit($id)
    {
        // Data dummy untuk contoh
        $user = [
            'id' => $id,
            'user_id' => 'USR001',
            'name' => 'John Doe',
            'email' => 'john.doe@company.com',
            'role' => 'Administrator',
            'department' => 'IT'
        ];

        return view('user.edit', ['user' => $user]);
    }

    /**
     * UPDATE USER YANG SUDAH ADA
     */
    public function update(Request $request, $id)
    {
        // 1. VALIDASI DATA
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'role' => 'required|string',
            'department' => 'required|string'
        ]);

        // 2. PROSES UPDATE KE DATABASE
        // $user = User::find($id);
        // $user->update([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'role' => $request->role,
        //     'department' => $request->department
        // ]);

        // 3. REDIRECT KE HALAMAN USER
        return redirect()->route('user.index')
                         ->with('success', 'User berhasil diupdate!');
    }

    /**
     * HAPUS USER
     */
    public function destroy($id)
    {
        // 1. CARI DAN HAPUS USER
        // $user = User::find($id);
        // $user->delete();

        // 2. REDIRECT KE HALAMAN USER
        return redirect()->route('user.index')
                         ->with('success', 'User berhasil dihapus!');
    }
}