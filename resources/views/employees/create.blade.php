@extends('layouts.app')

@section('title', 'Add Employee - Employee Management System')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-user-plus me-2"></i>Add New Employee</h2>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to List
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Employee Code *</label>
                    <input type="text" class="form-control" name="emp_code" value="{{ old('emp_code') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Employee ID *</label>
                    <input type="number" class="form-control" name="emp_id" value="{{ old('emp_id') }}" required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Salutation</label>
                    <select class="form-select" name="salutation">
                        <option value="">Select</option>
                        <option value="Mr." {{ old('salutation') == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                        <option value="Ms." {{ old('salutation') == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                        <option value="Dr." {{ old('salutation') == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                        <option value="Prof." {{ old('salutation') == 'Prof.' ? 'selected' : '' }}>Prof.</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label class="form-label">Full Name *</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Gender *</label>
                    <select class="form-select" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="MALE" {{ old('gender') == 'MALE' ? 'selected' : '' }}>Male</option>
                        <option value="FEMALE" {{ old('gender') == 'FEMALE' ? 'selected' : '' }}>Female</option>
                        <option value="OTHER" {{ old('gender') == 'OTHER' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category *</label>
                    <select class="form-select" name="category" required>
                        <option value="">Select Category</option>
                        <option value="GENERAL" {{ old('category') == 'GENERAL' ? 'selected' : '' }}>General</option>
                        <option value="OBC" {{ old('category') == 'OBC' ? 'selected' : '' }}>OBC</option>
                        <option value="SC" {{ old('category') == 'SC' ? 'selected' : '' }}>SC</option>
                        <option value="ST" {{ old('category') == 'ST' ? 'selected' : '' }}>ST</option>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Date of Birth *</label>
                    <input type="date" class="form-control" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date of Appointment *</label>
                    <input type="date" class="form-control" name="date_of_appointment" value="{{ old('date_of_appointment') }}" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Mobile Number</label>
                    <input type="tel" class="form-control" name="mobile" value="{{ old('mobile') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="{{ old('email') }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">NIC Email</label>
                    <input type="email" class="form-control" name="nic_email" value="{{ old('nic_email') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Home Town</label>
                    <input type="text" class="form-control" name="home_town" value="{{ old('home_town') }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Designation at Appointment *</label>
                    <input type="text" class="form-control" name="designation_at_appointment" value="{{ old('designation_at_appointment') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Current Designation *</label>
                    <input type="text" class="form-control" name="designation_at_present" value="{{ old('designation_at_present') }}" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Present Posting *</label>
                    <input type="text" class="form-control" name="present_posting" value="{{ old('present_posting') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status *</label>
                    <select class="form-select" name="status" required>
                        <option value="">Select Status</option>
                        <option value="EXISTING" {{ old('status') == 'EXISTING' ? 'selected' : '' }}>Existing</option>
                        <option value="RETIRED" {{ old('status') == 'RETIRED' ? 'selected' : '' }}>Retired</option>
                        <option value="TRANSFERRED" {{ old('status') == 'TRANSFERRED' ? 'selected' : '' }}>Transferred</option>
                        <option value="TERMINATED" {{ old('status') == 'TERMINATED' ? 'selected' : '' }}>Terminated</option>
                    </select>
                </div>
                
                <div class="col-12">
                    <label class="form-label">Education</label>
                    <textarea class="form-control" name="education" rows="3">{{ old('education') }}</textarea>
                </div>
                
                <div class="col-12">
                    <label class="form-label">Residential Address</label>
                    <textarea class="form-control" name="residential_address" rows="2">{{ old('residential_address') }}</textarea>
                </div>
                
                <div class="col-12">
                    <label class="form-label">Photo</label>
                    <input type="file" class="form-control" name="photo" accept="image/*">
                </div>
                
                <div class="col-12">
                    <h6 class="mt-3 mb-3">Additional Information</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Personal File No</label>
                            <input type="text" class="form-control" name="personal_file_no" value="{{ old('personal_file_no') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pension File Number</label>
                            <input type="text" class="form-control" name="pension_file_number" value="{{ old('pension_file_number') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Office Landline</label>
                            <input type="text" class="form-control" name="office_landline_number" value="{{ old('office_landline_number') }}">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Department/Section Incharge</label>
                            <input type="text" class="form-control" name="department_section_incharge" value="{{ old('department_section_incharge') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date of Retirement</label>
                            <input type="date" class="form-control" name="date_of_retirement" value="{{ old('date_of_retirement') }}">
                        </div>
                        
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="phd_holder" value="1" {{ old('phd_holder') ? 'checked' : '' }}>
                                <label class="form-check-label">PhD Holder</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pwd" value="1" {{ old('pwd') ? 'checked' : '' }}>
                                <label class="form-check-label">PWD</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="apar_hod" value="1" {{ old('apar_hod') ? 'checked' : '' }}>
                                <label class="form-check-label">APAR HOD</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save me-2"></i>Save Employee
                    </button>
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection