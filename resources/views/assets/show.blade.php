{{-- resources/views/assets/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Aset - ' . $asset->name)

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Aset</h1>
        <div>
            <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('assets.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Aset</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nama Aset</th>
                                    <td>{{ $asset->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kategori</th>
                                    <td>
                                        <span class="badge badge-primary">{{ $asset->category->name }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Nomor Serial</th>
                                    <td><code>{{ $asset->serial_number }}</code></td>
                                </tr>
                                <tr>
                                    <th>Lokasi</th>
                                    <td>{{ $asset->location }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Status</th>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'available' => 'success',
                                                'in_use' => 'primary',
                                                'maintenance' => 'warning',
                                                'broken' => 'danger'
                                            ];
                                            $statusLabels = [
                                                'available' => 'Tersedia',
                                                'in_use' => 'Sedang Digunakan',
                                                'maintenance' => 'Dalam Perbaikan',
                                                'broken' => 'Rusak'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$asset->status] }}">
                                            {{ $statusLabels[$asset->status] }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pembelian</th>
                                    <td>{{ $asset->purchase_date->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Harga Beli</th>
                                    <td>Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Ditambahkan</th>
                                    <td>{{ $asset->created_at->diffForHumans() }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($asset->description)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Deskripsi</h6>
                            <p class="text-muted">{{ $asset->description }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-edit"></i> Edit Aset
                        </a>
                        <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-block" 
                                    onclick="return confirm('Yakin ingin menghapus aset ini?')">
                                <i class="fas fa-trash"></i> Hapus Aset
                            </button>
                        </form>
                        <a href="{{ route('assets.index') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-list"></i> Lihat Semua Aset
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection