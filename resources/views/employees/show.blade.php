@extends('layouts.app')

@section('title', 'Employee Details - Employee Management System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-user me-2"></i>Employee Details</h2>
    <div>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-success me-2">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print me-2"></i>Print
        </button>
    </div>
</div>

<div class="row g-4">
    <!-- Basic Information -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                @if($employee->photo)
                    <img src="{{ asset('storage/' . $employee->photo) }}" class="mb-3" style="width: 150px; height: 150px; object-fit: cover; border-radius: 15px; border: 4px solid #fff; box-shadow: 0 5px 20px rgba(0,0,0,0.1);" alt="Employee Photo">
                @else
                    <div class="mb-3 mx-auto bg-primary text-white d-flex align-items-center justify-content-center" style="width: 150px; height: 150px; border-radius: 15px; font-size: 3rem;">
                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                    </div>
                @endif
                <h4>{{ $employee->salutation }} {{ $employee->name }}</h4>
                <p class="text-muted mb-3">{{ $employee->designation_at_present }}</p>
                <div class="row text-center">
                    <div class="col">
                        <h6 class="text-primary">{{ explode(' ', $employee->getServiceDuration())[0] }}</h6>
                        <small class="text-muted">Years Service</small>
                    </div>
                    <div class="col">
                        <h6 class="text-success">{{ $employee->getCurrentAge() }}</h6>
                        <small class="text-muted">Age</small>
                    </div>
                    <div class="col">
                        <h6 class="text-warning">{{ $employee->promotions->count() }}</h6>
                        <small class="text-muted">Promotions</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Nav tabs -->
        <ul class="nav nav-pills mb-3" id="employeeDetailTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="personal-tab" data-bs-toggle="pill" data-bs-target="#personal" type="button" role="tab">
                    <i class="fas fa-user me-2"></i>Personal Info
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="transfers-tab" data-bs-toggle="pill" data-bs-target="#transfers" type="button" role="tab">
                    <i class="fas fa-exchange-alt me-2"></i>Transfers
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="promotions-tab" data-bs-toggle="pill" data-bs-target="#promotions" type="button" role="tab">
                    <i class="fas fa-arrow-up me-2"></i>Promotions
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="dependents-tab" data-bs-toggle="pill" data-bs-target="#dependents" type="button" role="tab">
                    <i class="fas fa-users me-2"></i>Dependents
                </button>
            </li>
        </ul>
        
        <!-- Tab content -->
        <div class="tab-content" id="employeeDetailTabsContent">
            <!-- Personal Info Tab -->
            <div class="tab-pane fade show active" id="personal" role="tabpanel">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Employee Code</label>
                                <p class="fw-bold">{{ $employee->emp_code }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Employee ID</label>
                                <p class="fw-bold">{{ $employee->emp_id }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Gender</label>
                                <p class="fw-bold">{{ $employee->gender }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Category</label>
                                <p class="fw-bold"><span class="badge bg-info badge-custom">{{ $employee->category }}</span></p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Date of Birth</label>
                                <p class="fw-bold">{{ $employee->date_of_birth->format('d-m-Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Date of Appointment</label>
                                <p class="fw-bold">{{ $employee->date_of_appointment->format('d-m-Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Mobile</label>
                                <p class="fw-bold">{{ $employee->mobile ?? 'Not provided' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Email</label>
                                <p class="fw-bold">{{ $employee->email ?? 'Not provided' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">NIC Email</label>
                                <p class="fw-bold">{{ $employee->nic_email ?? 'Not provided' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Status</label>
                                <p class="fw-bold">
                                    <span class="badge {{ $employee->status == 'EXISTING' ? 'bg-success' : ($employee->status == 'RETIRED' ? 'bg-secondary' : 'bg-warning') }} badge-custom">
                                        {{ $employee->status }}
                                    </span>
                                </p>
                            </div>
                            @if($employee->education)
                            <div class="col-12">
                                <label class="form-label text-muted">Education</label>
                                <p class="fw-bold">{{ $employee->education }}</p>
                            </div>
                            @endif
                            @if($employee->home_town)
                            <div class="col-12">
                                <label class="form-label text-muted">Home Town</label>
                                <p class="fw-bold">{{ $employee->home_town }}</p>
                            </div>
                            @endif
                            @if($employee->residential_address)
                            <div class="col-12">
                                <label class="form-label text-muted">Residential Address</label>
                                <p class="fw-bold">{{ $employee->residential_address }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Transfers Tab -->
            <div class="tab-pane fade" id="transfers" role="tabpanel">
                <div class="card">
                    <div class="card-body">
                        @if($employee->transfers->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Region</th>
                                            <th>Joining Date</th>
                                            <th>Relieving Date</th>
                                            <th>Duration</th>
                                            <th>Order No</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($employee->transfers as $transfer)
                                        <tr>
                                            <td>{{ $transfer->present_region }}</td>
                                            <td>{{ $transfer->date_of_joining->format('d-m-Y') }}</td>
                                            <td>{{ $transfer->date_of_relieving ? $transfer->date_of_relieving->format('d-m-Y') : 'TILL DATE' }}</td>
                                            <td>{{ $transfer->duration ?? '-' }}</td>
                                            <td>{{ $transfer->transfer_order_no ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No transfer records available</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Promotions Tab -->
            <div class="tab-pane fade" id="promotions" role="tabpanel">
                <div class="card">
                    <div class="card-body">
                        @if($employee->promotions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>From</th>
                                            <th>To</th>
                                            <th>Date</th>
                                            <th>Score</th>
                                            <th>Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($employee->promotions as $promotion)
                                        <tr>
                                            <td><span class="badge bg-primary">{{ $promotion->promotion_type }}</span></td>
                                            <td>{{ $promotion->from_designation }}</td>
                                            <td>{{ $promotion->to_designation }}</td>
                                            <td>{{ $promotion->promotion_date->format('M Y') }}</td>
                                            <td>{{ $promotion->score ?? '-' }}</td>
                                            <td>
                                                @if($promotion->performance_rating)
                                                    <span class="badge bg-success">{{ $promotion->performance_rating }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-arrow-up fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No promotion records available</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Dependents Tab -->
            <div class="tab-pane fade" id="dependents" role="tabpanel">
                <div class="card">
                    <div class="card-body">
                        @if($employee->dependents->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Relationship</th>
                                            <th>Date of Birth</th>
                                            <th>Age</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($employee->dependents as $dependent)
                                        <tr>
                                            <td>{{ $dependent->name_of_family_member }}</td>
                                            <td>{{ $dependent->relationship }}</td>
                                            <td>{{ $dependent->date_of_birth->format('d-m-Y') }}</td>
                                            <td>{{ $dependent->getCurrentAge() }}</td>
                                            <td>{{ $dependent->dependent_remarks ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No dependents information available</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection