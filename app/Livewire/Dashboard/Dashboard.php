<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        // Periode bulan ini (format Indonesia)
        $periodeBulanIni = \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM YYYY');

        // Greeting berdasarkan jam (WIB)
        $hour = (int) now('Asia/Jakarta')->format('H');
        if ($hour >= 5 && $hour < 12) {
            $greeting = 'Selamat Pagi';
        } elseif ($hour >= 12 && $hour < 15) {
            $greeting = 'Selamat Siang';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat Sore';
        } else {
            $greeting = 'Selamat Malam';
        }

        return view('livewire.dashboard.dashboard', [
            'greeting'        => $greeting,
            'userName'        => Auth::user()->name,
            'totalKaryawan'   => Employee::count(),
            'totalGaji'       => Payroll::where('month_year', $periodeBulanIni)->sum('net_salary'),
            'slipBulanIni'    => Payroll::where('month_year', $periodeBulanIni)->count(),
            'periodeBulanIni' => $periodeBulanIni,
            'recentEmployees' => Employee::orderBy('created_at', 'desc')->take(5)->get(),
            'recentPayrolls'  => Payroll::with('employee')->orderBy('created_at', 'desc')->take(5)->get(),
        ])->layout('layouts.app');
    }
}
