<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Posts;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        $months = (int)($request->get('months', 6));
        $months = max(1, min(6, $months));

        $labels = [];
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $start = Carbon::now()->subMonths($i)->startOfMonth();
            $end = (clone $start)->endOfMonth();
            $labels[] = $start->isoFormat('MMM Y');
            $data[] = Posts::whereBetween('created_at', [$start, $end])->count();
        }

        return view('admin.statistics.index', [
            'labels' => $labels,
            'data' => $data,
            'months' => $months,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $months = (int)($request->get('months', 6));
        $months = max(1, min(6, $months));

        $labels = [];
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $start = Carbon::now()->subMonths($i)->startOfMonth();
            $end = (clone $start)->endOfMonth();
            $labels[] = $start->isoFormat('MMM Y');
            $data[] = Posts::whereBetween('created_at', [$start, $end])->count();
        }

        $html = view('admin.statistics.pdf', compact('labels', 'data', 'months'))->render();

        $pdf = app('dompdf.wrapper');
        $pdf->loadHTML($html);
        return $pdf->download('statistik-postingan.pdf');
    }
}


