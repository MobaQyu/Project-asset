<?php
// File: app/Http/Controllers/DataController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    /**
     * Menampilkan semua data
     */
    public function index()
    {
        // Logic untuk mengambil semua data dari database
        // $allData = DataModel::all();
        
        // Untuk sementara, kita buat data dummy
        $data = [
            'datasets' => [
                ['id' => 'DATA001', 'name' => 'Customer Data', 'type' => 'CSV'],
                ['id' => 'DATA002', 'name' => 'Sales Report', 'type' => 'Excel'],
            ]
        ];

        return view('data.index', $data);
    }

    /**
     * Menampilkan form tambah data
     */
    public function create()
    {
        return view('data.create');
    }

    /**
     * Menyimpan data baru
     */
    public function store(Request $request)
    {
        // VALIDASI: Memastikan data yang dikirim user valid
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'file' => 'required|file'
        ]);

        // PROSES: Menyimpan data ke database
        // $data = new DataModel();
        // $data->name = $request->name;
        // $data->type = $request->type;
        // $data->save();

        // REDIRECT: Kembali ke halaman data dengan pesan sukses
        return redirect()->route('data.index')
                         ->with('success', 'Data berhasil ditambahkan!');
    }
}