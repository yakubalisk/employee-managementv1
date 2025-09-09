@extends('layouts.app')

@section('title', 'Employees - Employee Management System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-users me-2"></i>Employee Management</h2>
    <div>
        <a href="{{ route('employees.create') }}" class="btn btn-success me-2">
            <i class="fas fa-plus me-2"></i>Add Employee
        </a>
        <a href="{{ route('employees.report') }}" class="btn btn-info">
            <i class="fas fa-chart-bar me-2"></i>View Report
        </a>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('employees.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Search employees..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">All Status</option>
                        <option value="EXISTING" {{ request('status') == 'EXISTING' ? 'selected' : '' }}>Existing</option>
                        <option value="RETIRED" {{ request('status') == 'RETIRED' ? 'selected' : '' }}>Retired</option>
                        <option value="TRANSFERRED" {{ request('status') == 'TRANSFERRED' ? 'selected' : '' }}>Transferred</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="category">
                        <option value="">All Categories</option>
                        <option value="OBC" {{ request('category') == 'OBC' ? 'selected' : '' }}>OBC</option>
                        <option value="SC" {{ request('category') == 'SC' ? 'selected' : '' }}>SC</option>
                        <option value="ST" {{ request('category') == 'ST' ? 'selected' : '' }}>ST</option>
                        <option value="GENERAL" {{ request('category') == 'GENERAL' ? 'selected' : '' }}>General</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Employee List -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Photo</th>
                        <th>Emp Code</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Joining Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td>
                            @if($employee->photo)
                                <img src="{{ asset('storage/' . $employee->photo) }}" class="employee-photo" alt="Employee Photo">
                            @else
                                <div class="employee-photo bg-primary text-white d-flex align-items-center justify-content-center">
                                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td><strong>{{ $employee->emp_code }}</strong></td>
                        <td>
                            <div>
                                <h6 class="mb-0">{{ $employee->salutation }} {{ $employee->name }}</h6>
                                <small class="text-muted">{{ $employee->email ?? 'No email' }}</small>
                            </div>
                        </td>
                        <td>{{ $employee->designation_at_present }}</td>
                        <td>
                            <span class="badge bg-info badge-custom">{{ $employee->category }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $employee->status == 'EXISTING' ? 'bg-success' : ($employee->status == 'RETIRED' ? 'bg-secondary' : 'bg-warning') }} badge-custom">
                                {{ $employee->status }}
                            </span>
                        </td>
                        <td>{{ $employee->date_of_appointment->format('d-m-Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('employees.show', $employee) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline-success">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('employees.destroy', $employee) }}" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No employees found</p>
                            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add First Employee
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
@if($employees->hasPages())
<div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted">
        Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} entries
    </div>
    {{ $employees->links() }}
</div>
@endif
@endsection