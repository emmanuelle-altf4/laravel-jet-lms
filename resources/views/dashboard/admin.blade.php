@extends('layouts.admin')

@section('header')
    Admin Dashboard
@endsection

@section('content')
    <style>
        .welcome-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            border: 1px solid #f0f0f0;
        }

        .welcome-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: #1e1e1e;
            margin-bottom: 0.5rem;
        }

        .welcome-subtitle {
            color: #666;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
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

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e1e1e;
        }

        .stat-label {
            color: #666;
            font-size: 0.875rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e1e1e;
            margin: 2rem 0 1rem;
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
            margin-right: 0.5rem;
            border: none;
            cursor: pointer;
            display: inline-block;
        }

        .btn-view {
            background: #f0f0f0;
            color: #1e1e1e;
        }

        .btn-view:hover {
            background: #e4e4e4;
        }

        .btn-approve {
            background: #1e1e1e;
            color: white;
        }

        .btn-approve:hover {
            background: #333;
        }

        .btn-toggle {
            background: #f0f0f0;
            color: #1e1e1e;
        }

        .btn-toggle:hover {
            background: #e4e4e4;
        }

        .search-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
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

        .quick-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .quick-action-btn {
            padding: 0.75rem 1.5rem;
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 8px;
            text-decoration: none;
            color: #1e1e1e;
            font-weight: 500;
            transition: all 0.2s;
        }

        .quick-action-btn:hover {
            border-color: #1e1e1e;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .search-bar {
                flex-direction: column;
            }
            
            .quick-actions {
                flex-direction: column;
            }
        }
    </style>

    <!-- Welcome Card -->
    <div class="welcome-card">
        <div class="welcome-title">Welcome back, {{ auth()->user()->name }}! 😊</div>
        <div class="welcome-subtitle">Here's what's happening with your school today.</div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-number">{{ $stats['total_teachers'] ?? 0 }}</span>
            </div>
            <div class="stat-label">Total Teachers</div>
            <div style="margin-top: 0.5rem; font-size: 0.875rem; color: #666;">
                {{ $stats['active_teachers'] ?? 0 }} active • {{ $stats['pending_teachers'] ?? 0 }} pending
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-number">{{ $stats['total_courses'] ?? 0 }}</span>
            </div>
            <div class="stat-label">Total Courses</div>
            <div style="margin-top: 0.5rem; font-size: 0.875rem; color: #666;">
                Across {{ $stats['total_teachers'] ?? 0 }} teachers
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Teachers Management Section -->
    <h3 class="section-title">Teacher Management</h3>
    
    <!-- Search and Filter -->
    <div class="search-bar">
        <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 1rem; width: 100%;">
            <input 
                type="text" 
                name="search" 
                class="search-input" 
                placeholder="Search teachers by name or email..."
                value="{{ request('search') }}"
            >
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Teachers</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Only</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Approval</option>
            </select>
            <input type="hidden" name="role" value="teacher">
        </form>
    </div>

    <!-- Teachers Table -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Courses</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers ?? [] as $teacher)
                <tr>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>{{ $teacher->teaching_courses_count ?? 0 }} courses</td>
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
                        <a href="{{ route('admin.users.show', $teacher->id) }}" class="action-btn btn-view">View</a>
                        
                        @if(!$teacher->approved_at)
                            <form method="POST" action="{{ route('admin.users.approve', $teacher->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="action-btn btn-approve">Approve</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.users.toggle-status', $teacher->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="action-btn btn-toggle">
                                    {{ $teacher->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem; color: #666;">
                        No teachers found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(isset($teachers) && method_exists($teachers, 'links'))
        <div class="pagination">
            {{ $teachers->links() }}
        </div>
    @endif

    <!-- Quick Actions -->
    <h3 class="section-title">Quick Actions</h3>
    <div class="quick-actions">
        <a href="{{ route('admin.users.index') }}?role=teacher&status=pending" class="quick-action-btn">
            View Pending Approvals
        </a>
        <a href="{{ route('admin.users.index') }}?role=teacher" class="quick-action-btn">
            View All Teachers
        </a>
        <a href="{{ route('admin.users.create') }}" class="quick-action-btn">
            Add New Teacher
        </a>
    </div>
@endsection