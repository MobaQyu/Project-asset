{{-- resources/views/assets/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Semua Aset')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Aset Kantor</h1>
        <a href="{{ route('assets.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Aset Baru
        </a>
    </div>

    <!-- Filter Section -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('assets.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="search">Cari Aset</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Nama atau serial...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="category">Kategori</label>
                            <select class="form-control" id="category" name="category">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="">Semua Status</option>
                                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                                <option value="in_use" {{ request('status') == 'in_use' ? 'selected' : '' }}>Digunakan</option>
                                <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Perbaikan</option>
                                <option value="broken" {{ request('status') == 'broken' ? 'selected' : '' }}>Rusak</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                                <a href="{{ route('assets.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-sync"></i> Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Assets Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Aset ({{ $assets->total() }} items)</h6>
    </div>
    <div class="card-body">
        @if($assets->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="25%">Nama Aset</th>
                        <th width="12%">Kategori</th>
                        <th width="12%">Serial Number</th>
                        <th width="12%">Lokasi</th>
                        <th width="10%">Status</th>
                        <th width="12%">Harga Beli</th>
                        <th width="17%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assets as $asset)
                    <tr>
                        <td>
                            <strong>{{ $asset->name }}</strong>
                            @if($asset->description)
                            <br><small class="text-muted">{{ Str::limit($asset->description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ $asset->category->name }}</span>
                        </td>
                        <td><code>{{ $asset->serial_number }}</code></td>
                        <td>{{ $asset->location }}</td>
                        <td>
                            @php
                                $statusConfig = [
                                    'available' => ['color' => 'success', 'label' => 'Tersedia'],
                                    'in_use' => ['color' => 'primary', 'label' => 'Digunakan'],
                                    'maintenance' => ['color' => 'warning', 'label' => 'Perbaikan'],
                                    'broken' => ['color' => 'danger', 'label' => 'Rusak']
                                ];
                                $config = $statusConfig[$asset->status];
                            @endphp
                            <span class="badge bg-{{ $config['color'] }}">
                                {{ $config['label'] }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('assets.show', $asset->id) }}" class="btn btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Hapus" 
                                            onclick="return confirm('Yakin ingin menghapus aset ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
   
            
            <!-- Pagination -->
            {{-- PAGINATION MINIMALIS --}}
            @if($assets->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted small">
                    Page {{ $assets->currentPage() }} of {{ $assets->lastPage() }}
                </div>
                
                <div class="pagination-minimal">
                    <a href="{{ $assets->previousPageUrl() }}" 
                    class="btn btn-sm btn-outline-primary {{ $assets->onFirstPage() ? 'disabled' : '' }}">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    
                    <span class="mx-3 text-muted">
                        {{ $assets->firstItem() }}-{{ $assets->lastItem() }} of {{ $assets->total() }}
                    </span>
                    
                    <a href="{{ $assets->nextPageUrl() }}" 
                    class="btn btn-sm btn-outline-primary {{ !$assets->hasMorePages() ? 'disabled' : '' }}">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @endif
            
            @else
            <div class="text-center py-4">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada aset</h5>
                <p class="text-muted">Mulai dengan menambahkan aset pertama Anda.</p>
                <a href="{{ route('assets.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Aset Pertama
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection