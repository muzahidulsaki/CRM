<?php

namespace App\Http\Controllers;

use App\Models\ClientPayment;
use App\Models\OtherIncome;
use App\Models\Expense;
use App\Models\VideoEditorLedger;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NetProfitController extends Controller
{
    public function index(Request $request): View
    {
        // 📅 ডেট ফিল্টার (Default Month অথবা Custom Date From & To)
        $startDate = $request->input('from_date');
        $endDate = $request->input('to_date');
        $selectedMonth = $request->input('month', date('Y-m'));

        $queryFrom = $startDate;
        $queryTo = $endDate;

        if (!$startDate && !$endDate && $selectedMonth) {
            $queryFrom = date('Y-m-01', strtotime($selectedMonth));
            $queryTo = date('Y-m-t', strtotime($selectedMonth));
        }

        // ১. অন্যান্য আয় (Others Income)
        $othersIncome = OtherIncome::when($queryFrom && $queryTo, function ($q) use ($queryFrom, $queryTo) {
            $q->whereBetween('income_date', [$queryFrom, $queryTo]);
        })->sum('amount');

        // ২. ক্লায়েন্ট কালেকশন (Client Payments)
        $clientCollection = ClientPayment::when($queryFrom && $queryTo, function ($q) use ($queryFrom, $queryTo) {
            $q->whereBetween('payment_date', [$queryFrom, $queryTo]);
        })->sum('amount');

        // মোট ইনকাম (Client Collections + Others Income)
        $totalIncome = $clientCollection + $othersIncome;

        // ৩. মোট খরচ (Total Expense)
        $totalExpense = Expense::when($queryFrom && $queryTo, function ($q) use ($queryFrom, $queryTo) {
            $q->whereBetween('expense_date', [$queryFrom, $queryTo]);
        })->sum('amount');

        // ৪. ভিডিও এডিটর খরচ (VE Expense)
        $veExpense = VideoEditorLedger::when($queryFrom && $queryTo, function ($q) use ($queryFrom, $queryTo) {
            $q->whereBetween('ledger_date', [$queryFrom, $queryTo]);
        })->sum('pay_amount');

        // ৫. নেট প্রফিট হিসাব (Total Income - Total Expense - VE Expense)
        $totalProfit = $totalIncome - ($totalExpense + $veExpense);

        return view('net-profit.index', compact(
            'othersIncome',
            'clientCollection',
            'totalIncome',
            'totalExpense',
            'veExpense',
            'totalProfit',
            'selectedMonth'
        ));
    }
}
