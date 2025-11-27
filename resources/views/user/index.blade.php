@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="content-header">
    <h2>User Management</h2>
    <div class="user-info">
        <div class="user-avatar">AD</div>
        <span>Admin User</span>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <span>All Users</span>
            <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add User
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>USR001</td>
                        <td>John Doe</td>
                        <td>john.doe@company.com</td>
                        <td>Administrator</td>
                        <td>IT</td>
                        <td><span class="status-badge status-agg">Active</span></td>
                        <td>
                            <a href="{{ route('user.edit', 1) }}" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>USR002</td>
                        <td>Jane Smith</td>
                        <td>jane.smith@company.com</td>
                        <td>Manager</td>
                        <td>Sales</td>
                        <td><span class="status-badge status-agg">Active</span></td>
                        <td>
                            <a href="{{ route('user.edit', 2) }}" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>USR003</td>
                        <td>Bob Johnson</td>
                        <td>bob.johnson@company.com</td>
                        <td>User</td>
                        <td>Marketing</td>
                        <td><span class="status-badge status-messages">Inactive</span></td>
                        <td>
                            <a href="{{ route('user.edit', 3) }}" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-edit"></i>
                            </a>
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
@endsectionpa