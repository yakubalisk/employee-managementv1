<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'EXISTING')->count();
        $retiredEmployees = Employee::where('status', 'RETIRED')->count();
        
        // Calculate average age
        $averageAge = Employee::selectRaw('AVG(YEAR(CURDATE()) - YEAR(date_of_birth)) as avg_age')->first()->avg_age ?? 0;
        $averageAge = round($averageAge, 1);
        
        $promotionsThisYear = Promotion::whereYear('promotion_date', date('Y'))->count();
        $employeesPromotedThisYear = Promotion::whereYear('promotion_date', date('Y'))
            ->distinct('employee_id')->count('employee_id');

        $recentPromotions = Promotion::with('employee')
            ->orderBy('promotion_date', 'desc')
            ->limit(5)
            ->get();

        // Chart data
        $monthlyData = [];
        for ($i = 0; $i < 12; $i++) {
            $month = Carbon::now()->startOfYear()->addMonths($i);
            $monthlyData[] = [
                'month' => $month->format('M'),
                'employees' => Employee::whereMonth('date_of_appointment', $month->month)
                    ->whereYear('date_of_appointment', $month->year)->count(),
                'promotions' => Promotion::whereMonth('promotion_date', $month->month)
                    ->whereYear('promotion_date', $month->year)->count(),
            ];
        }

        return view('dashboard', compact(
            'totalEmployees',
            'activeEmployees', 
            'retiredEmployees',
            'averageAge',
            'promotionsThisYear',
            'employeesPromotedThisYear',
            'recentPromotions',
            'monthlyData'
        ));
    }
}