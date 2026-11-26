<?php

namespace App\Http\Controllers;

use App\Models\OtherIncome;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OtherIncomeController extends Controller
{
    public function index(Request $request): View
    {
        $query = OtherIncome::with('receivedBy');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('income_no', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('received_from', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $selectedMonth = $request->input('month');

        if ($request->has('reset')) {
            // All data
        } elseif ($selectedMonth) {
            $query->whereYear('income_date', substr($selectedMonth, 0, 4))
                ->whereMonth('income_date', substr($selectedMonth, 5, 2));
        } elseif ($startDate && $endDate) {
            $query->whereBetween('income_date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('income_date', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('income_date', '<=', $endDate);
        } else {
            $query->whereBetween('income_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]);
        }

        $incomes = $query->orderBy('income_date', 'desc')->paginate(15)->withQueryString();

        $metrics = [
            'total_income' => OtherIncome::sum('amount'),
            'today_income' => OtherIncome::where('income_date', now()->toDateString())->sum('amount'),
            'month_income' => OtherIncome::whereBetween('income_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('amount'),
            'recurring_count' => OtherIncome::where('is_recurring', true)->count(),
        ];

        return view('other-incomes.index', [
            'incomes' => $incomes,
            'metrics' => $metrics,
            'categories' => OtherIncome::CATEGORIES,
            'methods' => OtherIncome::METHODS,
        ]);
    }

    public function create(): View
    {
        return view('other-incomes.create', [
            'categories' => OtherIncome::CATEGORIES,
            'methods' => OtherIncome::METHODS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', OtherIncome::CATEGORIES),
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'income_date' => 'required|date',
            'payment_method' => 'required|in:' . implode(',', OtherIncome::METHODS),
            'received_from' => 'nullable|string|max:255',
            'is_recurring' => 'nullable|boolean',
            'recurring_frequency' => 'nullable|in:Monthly,Initial,Yearly',
            'notes' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,webp',
        ]);

        $lastId = OtherIncome::max('id') + 1;
        $validated['income_no'] = 'OINC-' . date('Y') . '-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);
        $validated['received_by_id'] = auth()->id();
        $validated['is_recurring'] = !empty($validated['recurring_frequency']);

        if ($request->hasFile('attachment')) {
            $validated['attachment_path'] = $request->file('attachment')->store('other-incomes', 'public');
        }

        $income = OtherIncome::create($validated);

        return redirect()->route('other-incomes.index')
            ->with('success', "Other Income #{$income->income_no} logged successfully.");
    }

    public function show(OtherIncome $otherIncome): View
    {
        $otherIncome->load('receivedBy');
        return view('other-incomes.show', ['income' => $otherIncome]);
    }

    public function edit(OtherIncome $otherIncome): View
    {
        return view('other-incomes.edit', [
            'income' => $otherIncome,
            'categories' => OtherIncome::CATEGORIES,
            'methods' => OtherIncome::METHODS,
        ]);
    }

    public function update(Request $request, OtherIncome $otherIncome): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', OtherIncome::CATEGORIES),
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'income_date' => 'required|date',
            'payment_method' => 'required|in:' . implode(',', OtherIncome::METHODS),
            'received_from' => 'nullable|string|max:255',
            'recurring_frequency' => 'nullable|in:Monthly,Initial,Yearly',
            'notes' => 'nullable|string',
        ]);

        $validated['is_recurring'] = !empty($validated['recurring_frequency']);

        if ($request->hasFile('attachment')) {
            $validated['attachment_path'] = $request->file('attachment')->store('other-incomes', 'public');
        }

        $otherIncome->update($validated);

        return redirect()->route('other-incomes.index')
            ->with('success', "Other Income #{$otherIncome->income_no} updated successfully.");
    }

    public function destroy(OtherIncome $otherIncome): RedirectResponse
    {
        $otherIncome->delete();
        return redirect()->route('other-incomes.index')
            ->with('success', "Other Income deleted successfully.");
    }
}
