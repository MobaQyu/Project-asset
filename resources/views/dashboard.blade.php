@extends('layouts.app')

@section('title', 'Dashboard - Asset Management')
@section('page-title', 'Dashboard')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    /* QUICK ACTIONS STYLE - HANYA DI DASHBOARD */
    .quick-actions-section {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        border: 1px solid #e3e6f0;
    }
    
    .quick-action-card {
        text-align: center;
        padding: 2rem 1rem;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    .quick-action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        text-decoration: none;
        border-color: #4f46e5;
    }
    
    .quick-action-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.8rem;
    }
    
    .quick-action-title {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }
    
    .quick-action-desc {
        color: #6b7280;
        font-size: 0.9rem;
    }

    /* ACTIVITY TIMELINE HORIZONTAL */
    .activity-timeline-horizontal {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        padding: 1rem 0;
    }
    
    .activity-item-horizontal {
        min-width: 280px;
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        border: 1px solid #e3e6f0;
        transition: all 0.3s ease;
    }
    
    .activity-item-horizontal:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .activity-icon-horizontal {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.2rem;
    }
    .chart-bar {
        position: relative;
        height: 300px;
        width: 100%;
    }
</style>

<!-- Quick Actions Section -->
<div class="quick-actions-section">
    <div class="row">
        <div class="col-12">
            <h5 class="mb-4 text-gray-800">Quick Actions</h5>
        </div>
    </div>
    <div class="row g-4">
        <!-- Tambah Data -->
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('assets.create') }}" class="quick-action-card">
                <div class="quick-action-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="quick-action-title">Tambah Data</div>
                <div class="quick-action-desc">Tambah aset baru ke sistem</div>
            </a>
        </div>
        
        <!-- Lihat Data -->
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('assets.index') }}" class="quick-action-card">
                <div class="quick-action-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-list"></i>
                </div>
                <div class="quick-action-title">Lihat Data</div>
                <div class="quick-action-desc">Lihat semua aset yang tersedia</div>
            </a>
        </div>
        
        <!-- Export Data -->
        <div class="col-xl-3 col-md-6">
            <a href="#" class="quick-action-card">
                <div class="quick-action-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-file-export"></i>
                </div>
                <div class="quick-action-title">Export Data</div>
                <div class="quick-action-desc">Export data ke Excel/PDF</div>
            </a>
        </div>
        
        <!-- Laporan -->
        <div class="col-xl-3 col-md-6">
            <a href="#" class="quick-action-card">
                <div class="quick-action-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="quick-action-title">Laporan</div>
                <div class="quick-action-desc">Lihat laporan statistik</div>
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    <!-- Total Assets Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Aset</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAssets }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-boxes fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Assets Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Tersedia</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $availableAssets }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- In Use Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Sedang Digunakan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $inUseAssets }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-laptop fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Maintenance Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Perlu Maintenance</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $maintenanceAssets }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tools fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Asset Distribution Chart - BAR CHART -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Distribusi Aset per Kategori</h6>
            </div>
            <div class="card-body">
                <div class="chart-bar">
                    <canvas id="assetCategoryBarChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity - HORIZONTAL LAYOUT -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terbaru</h6>
            </div>
            <div class="card-body">
                @if($recentActivities->count() > 0)
                    <div class="activity-timeline-horizontal">
                        @foreach($recentActivities->take(5) as $activity)
                        <div class="activity-item-horizontal">
                            <div class="activity-icon-horizontal bg-success text-white">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div class="activity-content">
                                <h6 class="mb-2">Aset Baru Ditambahkan</h6>
                                <p class="mb-2 text-muted small">
                                    <strong>{{ $activity->name }}</strong><br>
                                    {{ $activity->category->name }}
                                </p>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $activity->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <h5>Belum ada aktivitas</h5>
                        <p>Mulai dengan menambahkan aset pertama</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('assetCategoryBarChart');
    
    if (ctx) {
        const chartLabels = {!! json_encode($chartLabels) !!};
        const chartData = {!! json_encode($chartData) !!};
        const chartColors = {!! json_encode($chartColors) !!};
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Jumlah Aset',
                    data: chartData,
                    backgroundColor: '#8B5FBF', // Warna ungu solid
                    borderColor: '#6A4A9A',     // Border lebih gelap
                    borderWidth: 2,
                    borderRadius: 8,            // Sudut melengkung
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(139, 95, 191, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#6A4A9A',
                        borderWidth: 1,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return `Jumlah Aset: ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        },
                        title: {
                            display: true,
                            text: 'Jumlah Aset',
                            font: {
                                weight: 'bold'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Kategori Aset',
                            font: {
                                weight: 'bold'
                            }
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeInOutQuart'
                }
            }
        });
    }
});
</script>
@endpush


@endsection