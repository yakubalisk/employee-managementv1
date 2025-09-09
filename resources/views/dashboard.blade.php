@extends('layouts.app')

@section('title', 'Dashboard - Employee Management System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
    <div class="text-muted">
        <i class="fas fa-calendar me-1"></i>{{ date('F d, Y') }}
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x mb-3"></i>
                <h3 class="mb-1">{{ $totalEmployees }}</h3>
                <p class="mb-0">Total Employees</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card stats-card-success">
            <div class="card-body text-center">
                <i class="fas fa-user-check fa-2x mb-3"></i>
                <h3 class="mb-1">{{ $activeEmployees }}</h3>
                <p class="mb-0">Active Employees</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card stats-card-warning">
            <div class="card-body text-center">
                <i class="fas fa-arrow-up fa-2x mb-3"></i>
                <h3 class="mb-1">{{ $promotionsThisYear }}</h3>
                <p class="mb-0">Promotions This Year</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card stats-card-info">
            <div class="card-body text-center">
                <i class="fas fa-birthday-cake fa-2x mb-3"></i>
                <h3 class="mb-1">{{ number_format($averageAge, 1) }}</h3>
                <p class="mb-0">Average Age</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Recent Activity -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Monthly Statistics</h5>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Promotions</h5>
            </div>
            <div class="card-body">
                @if($recentPromotions->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentPromotions as $promotion)
                        <div class="list-group-item border-0 px-0">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-success rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas fa-arrow-up text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $promotion->employee->name }}</h6>
                                    <small class="text-muted">Promoted to {{ $promotion->to_designation }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-chart-line fa-2x text-muted mb-3"></i>
                        <p class="text-muted">No recent promotions</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Monthly Statistics Chart
const ctx = document.getElementById('monthlyChart').getContext('2d');
const monthlyChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($monthlyData, 'month')) !!},
        datasets: [{
            label: 'New Employees',
            data: {!! json_encode(array_column($monthlyData, 'employees')) !!},
            borderColor: '#667eea',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Promotions',
            data: {!! json_encode(array_column($monthlyData, 'promotions')) !!},
            borderColor: '#764ba2',
            backgroundColor: 'rgba(118, 75, 162, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection