@extends('layouts.admin')

@section('header', 'Teacher Management')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e1e1e;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: #666;
        font-size: 0.875rem;
    }

    .stat-sub {
        font-size: 0.75rem;
        color: #999;
        margin-top: 0.5rem;
    }

    .table-container {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        padding: 1rem 0.5rem;
        color: #666;
        font-weight: 500;
        font-size: 0.875rem;
        border-bottom: 1px solid #f0f0f0;
    }

    td {
        padding: 1rem 0.5rem;
        border-bottom: 1px solid #f0f0f0;
    }

    tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .status-active {
        background: #e6f7e6;
        color: #0a7e0a;
    }

    .status-pending {
        background: #fff3e0;
        color: #b45f06;
    }

    .status-inactive {
        background: #fee9e9;
        color: #b71c1c;
    }

    .action-btn {
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        text-decoration: none;
        margin-right: 0.25rem;
        border: none;
        cursor: pointer;
        display: inline-block;
    }

    .btn-view {
        background: #f0f0f0;
        color: #1e1e1e;
    }

    .btn-edit {
        background: #1e1e1e;
        color: white;
    }

    .btn-approve {
        background: #10b981;
        color: white;
    }

    .btn-deactivate {
        background: #f59e0b;
        color: white;
    }

    .btn-activate {
        background: #10b981;
        color: white;
    }

    .btn-delete {
        background: #ef4444;
        color: white;
    }

    .search-bar {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        align-items: center;
    }

    .search-input {
        flex: 1;
        padding: 0.75rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.875rem;
    }

    .search-input:focus {
        outline: none;
        border-color: #1e1e1e;
    }

    .filter-select {
        padding: 0.75rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.875rem;
        background: white;
        min-width: 150px;
    }

    .btn-primary {
        background: #1e1e1e;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
        cursor: pointer;
    }

    .btn-primary:hover {
        background: #333;
    }

    .pagination {
        margin-top: 1.5rem;
        display: flex;
        justify-content: center;
    }

    .alert {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .alert-success {
        background: #e6f7e6;
        border: 1px solid #b8e0b8;
        color: #0a7e0a;
    }

    .alert-error {
        background: #fee9e9;
        border: 1px solid #f5c2c2;
        color: #b71c1c;
    }

    .action-form {
        display: inline;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .search-bar {
            flex-direction: column;
            align-items: stretch;
        }
        
        table {
            font-size: 0.875rem;
        }
        
        td {
            padding: 1rem 0.25rem;
        }
        
        .action-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.7rem;
        }
    }
</style>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-label">Total Teachers</div>
        <div class="stat-sub">All registered teachers</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['active'] }}</div>
        <div class="stat-label">Active</div>
        <div class="stat-sub">Currently teaching</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['pending'] }}</div>
        <div class="stat-label">Pending</div>
        <div class="stat-sub">Awaiting approval</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $stats['inactive'] }}</div>
        <div class="stat-label">Inactive</div>
        <div class="stat-sub">Account disabled</div>
    </div>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif

<!-- Actions Bar -->
<div class="search-bar">
    <form method="GET" action="{{ route('admin.teachers.index') }}" style="display: flex; gap: 1rem; width: 100%;">
        <input 
            type="text" 
            name="search" 
            class="search-input" 
            placeholder="Search teachers by name, email, or phone..."
            value="{{ request('search') }}"
        >
        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Only</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive Only</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Approval</option>
        </select>
    </form>
    <a href="{{ route('admin.teachers.create') }}" class="btn-primary">
        <span>+</span> Add New Teacher
    </a>
</div>

<!-- Teachers Table -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Courses</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teachers as $teacher)
            <tr>
                <td>{{ $teacher->name }}</td>
                <td>{{ $teacher->email }}</td>
                <td>{{ $teacher->phone ?? '—' }}</td>
                <td>{{ $teacher->courses_count ?? 0 }}</td>
                <td>
                    @if(!$teacher->approved_at)
                        <span class="status-badge status-pending">Pending</span>
                    @elseif($teacher->is_active)
                        <span class="status-badge status-active">Active</span>
                    @else
                        <span class="status-badge status-inactive">Inactive</span>
                    @endif
                </td>
                <td>{{ $teacher->created_at->format('M d, Y') }}</td>
                <td>
                    <a href="{{ route('admin.teachers.show', $teacher->id) }}" class="action-btn btn-view">View</a>
                    <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="action-btn btn-edit">Edit</a>
                    
                    @if(!$teacher->approved_at)
                        <form method="POST" action="{{ route('admin.teachers.approve', $teacher->id) }}" class="action-form">
                            @csrf
                            <button type="submit" class="action-btn btn-approve">Approve</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.teachers.toggle-status', $teacher->id) }}" class="action-form">
                            @csrf
                            <button type="submit" class="action-btn {{ $teacher->is_active ? 'btn-deactivate' : 'btn-activate' }}">
                                {{ $teacher->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher->id) }}" class="action-form" onsubmit="return confirm('Are you sure you want to delete this teacher?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn btn-delete">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 2rem; color: #666;">
                    No teachers found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if(method_exists($teachers, 'links'))
    <div class="pagination">
        {{ $teachers->links() }}
    </div>
@endif
@endsection