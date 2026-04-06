<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\FinancialService;
use Illuminate\Http\Request;

class FinancialController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        
        $financialService = new FinancialService();
        $summary = $financialService->getMonthlyRevenue(config('app.professional_id', 1), $month, $year);
        
        $transactions = Transaction::with(['contact', 'appointment'])
            ->where('professional_id', config('app.professional_id', 1))
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('dashboard.financial', compact('transactions', 'summary', 'month', 'year'));
    }
}
