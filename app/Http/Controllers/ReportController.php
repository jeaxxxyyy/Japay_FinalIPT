<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $salesData = [
            ['product' => 'Velvet Matte Lipstick', 'sales' => 45, 'revenue' => 15705],
            ['product' => 'HD Foundation SPF30', 'sales' => 28, 'revenue' => 25172],
            ['product' => 'Volume Mascara', 'sales' => 32, 'revenue' => 14368],
            ['product' => 'Rose Glow Blush', 'sales' => 51, 'revenue' => 15249],
            ['product' => 'Smokey Eye Palette', 'sales' => 19, 'revenue' => 15181],
        ];

        return view('admin.reports.index', ['salesData' => $salesData]);
    }

    public function export()
    {
        return back()->with('success', 'Report exported successfully!');
    }
}
