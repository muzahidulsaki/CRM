<?php

namespace App\Http\Controllers;

use App\Models\OurAd;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OurAdController extends Controller
{
   public function index(Request $request): View
    {
        $query = OurAd::with('creator');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ad_no', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($country = $request->input('country')) {
            $query->where('country', $country);
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $selectedMonth = $request->input('month');

        if ($request->has('reset')) {
            // সব ডেটা দেখাবে
        } elseif ($selectedMonth) {
            $query->whereYear('ad_date', substr($selectedMonth, 0, 4))
                ->whereMonth('ad_date', substr($selectedMonth, 5, 2));
        } elseif ($startDate && $endDate) {
            $query->whereBetween('ad_date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('ad_date', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('ad_date', '<=', $endDate);
        } else {
            // ডিফল্টভাবে বর্তমান মাসের ডেটা দেখাবে
            $query->whereBetween('ad_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]);
        }

        $ads = $query->orderBy('ad_date', 'desc')->paginate(15)->withQueryString();

        $metrics = [
            'total_cost' => OurAd::sum('cost_amount'),
            'month_cost' => OurAd::whereBetween('ad_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('cost_amount'),
            'total_engagements' => OurAd::sum('engage_qty'),
            'month_engagements' => OurAd::whereBetween('ad_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('engage_qty'),
        ];

        return view('our-ads.index', [
            'ads' => $ads,
            'metrics' => $metrics,
            'categories' => OurAd::CATEGORIES,
            'countries' => OurAd::COUNTRIES,
        ]);
    }

    
    public function create(): View
    {
        return view('our-ads.create', [
            'categories' => OurAd::CATEGORIES,
            'countries' => OurAd::COUNTRIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ad_date' => 'required|date',
            'category' => 'required|string',
            'country' => 'required|string',
            'previous_dollar' => 'required|numeric|min:0',
            'running_dollar' => 'required|numeric|min:0',
            'previous_engage_q' => 'required|integer|min:0',
            'running_engage_q' => 'required|integer|min:0',
        ]);

        // ফর্মেট অনুযায়ী অটো ক্যালকুলেশন
        $totalDollarCost = max(0, $validated['running_dollar'] - $validated['previous_dollar']);
        $engageQty = max(0, $validated['running_engage_q'] - $validated['previous_engage_q']);
        $costAmount = $totalDollarCost * 135; // ১ ডলার = ১৩৫ বিডিটি
        $costPerEngage = $engageQty > 0 ? ($costAmount / $engageQty) : 0;

        $lastId = OurAd::max('id') + 1;
        $validated['ad_no'] = 'OADS-' . date('Y') . '-' . str_pad($lastId, 4, '0', STR_PAD_LEFT);
        $validated['total_dollar_cost'] = $totalDollarCost;
        $validated['engage_qty'] = $engageQty;
        $validated['cost_amount'] = $costAmount;
        $validated['cost_per_engage'] = $costPerEngage;
        $validated['created_by_id'] = auth()->id();

        OurAd::create($validated);

        return redirect()->route('our-ads.index')->with('success', 'Ad campaign record logged successfully.');
    }

    public function show(OurAd $ourAd): View
    {
        return view('our-ads.show', ['ad' => $ourAd]);
    }

    public function edit(OurAd $ourAd): View
    {
        return view('our-ads.edit', [
            'ad' => $ourAd,
            'categories' => OurAd::CATEGORIES,
            'countries' => OurAd::COUNTRIES,
        ]);
    }

    public function update(Request $request, OurAd $ourAd): RedirectResponse
    {
        $validated = $request->validate([
            'ad_date' => 'required|date',
            'category' => 'required|string',
            'country' => 'required|string',
            'previous_dollar' => 'required|numeric|min:0',
            'running_dollar' => 'required|numeric|min:0',
            'previous_engage_q' => 'required|integer|min:0',
            'running_engage_q' => 'required|integer|min:0',
        ]);

        $totalDollarCost = max(0, $validated['running_dollar'] - $validated['previous_dollar']);
        $engageQty = max(0, $validated['running_engage_q'] - $validated['previous_engage_q']);
        $costAmount = $totalDollarCost * 135;
        $costPerEngage = $engageQty > 0 ? ($costAmount / $engageQty) : 0;

        $validated['total_dollar_cost'] = $totalDollarCost;
        $validated['engage_qty'] = $engageQty;
        $validated['cost_amount'] = $costAmount;
        $validated['cost_per_engage'] = $costPerEngage;

        $ourAd->update($validated);

        return redirect()->route('our-ads.index')->with('success', 'Ad campaign record updated successfully.');
    }

    public function destroy(OurAd $ourAd): RedirectResponse
    {
        $ourAd->delete();
        return redirect()->route('our-ads.index')->with('success', 'Ad campaign record deleted successfully.');
    }
}
