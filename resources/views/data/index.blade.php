@extends('layouts.app')

@section('title', 'Data Management')

@section('content')
<div class="content-header">
    <h2>Data Management</h2>
    <div class="user-info">
        <div class="user-avatar">AD</div>
        <span>Admin User</span>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <span>All Data</span>
            <button class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Data
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Created At</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>DATA001</td>
                        <td>Customer Data</td>
                        <td>CSV</td>
                        <td>2.5 MB</td>
                        <td>2024-01-15</td>
                        <td><span class="status-badge status-agg">Active</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>DATA002</td>
                        <td>Sales Report</td>
                        <td>Excel</td>
                        <td>1.8 MB</td>
                        <td>2024-01-14</td>
                        <td><span class="status-badge status-agg">Active</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>DATA003</td>
                        <td>Inventory</td>
                        <td>JSON</td>
                        <td>3.2 MB</td>
                        <td>2024-01-13</td>
                        <td><span class="status-badge status-messages">Processing</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection