<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use App\Models\Employee;

class HomeController extends Controller
{
    public function index()
{
    // Grafik 1: jumlah karyawan per posisi
    $positions = Position::withCount('employees')->get();
    $labels = $positions->pluck('name');
    $counts = $positions->pluck('employees_count');

    // Grafik 2: jumlah karyawan per kelompok umur
    $ageLabels = ['20–29', '30–39', '40–50'];
    $ageCounts = [
        Employee::whereBetween('age', [20, 29])->count(),
        Employee::whereBetween('age', [30, 39])->count(),
        Employee::whereBetween('age', [40, 50])->count(),
    ];

    return view('home', [
        'pageTitle' => 'Home',
        'labels' => $labels,
        'counts' => $counts,
        'ageLabels' => $ageLabels,
        'ageCounts' => $ageCounts,
    ]);
}
}


