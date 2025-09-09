<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_code', 'emp_id', 'salutation', 'name', 'gender', 'category',
        'education', 'mobile', 'email', 'nic_email', 'date_of_appointment',
        'designation_at_appointment', 'designation_at_present', 'present_posting',
        'residential_address', 'date_of_birth', 'date_of_retirement', 'home_town',
        'status', 'phd_holder', 'service_particulars_transferred', 'personal_file_no',
        'pension_file_number', 'pwd', 'department_section_incharge',
        'additional_section_incharge', 'office_landline_number', 'apar_hod',
        'karmayogi_certificate_completed', 'photo'
    ];

    protected $casts = [
        'date_of_appointment' => 'date',
        'date_of_birth' => 'date',
        'date_of_retirement' => 'date',
        'phd_holder' => 'boolean',
        'service_particulars_transferred' => 'boolean',
        'pwd' => 'boolean',
        'apar_hod' => 'boolean',
        'karmayogi_certificate_completed' => 'boolean',
    ];

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }

    public function promotions()
    {
        return $this->hasMany(Promotion::class);
    }

    public function financialUpgradations()
    {
        return $this->hasMany(FinancialUpgradation::class);
    }

    public function dependents()
    {
        return $this->hasMany(Dependent::class);
    }

    public function getCurrentAge()
    {
        return Carbon::parse($this->date_of_birth)->age;
    }

    public function getServiceDuration()
    {
        $startDate = Carbon::parse($this->date_of_appointment);
        $endDate = $this->status === 'RETIRED' ? Carbon::parse($this->date_of_retirement) : Carbon::now();
        
        $years = $endDate->diffInYears($startDate);
        $months = $endDate->diffInMonths($startDate) % 12;
        
        return "{$years} YEARS AND {$months} MONTHS";
    }

    public function getPromotionsThisYear()
    {
        return $this->promotions()->whereYear('promotion_date', date('Y'))->count();
    }
}