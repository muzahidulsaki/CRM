<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderReportController extends Controller
{
    public function index(Request $request): View
    {
        // ১. ডেট ফিল্টার হ্যান্ডেলিং (Default Month অথবা Custom Date Range)
        $startDate = $request->input('from_date');
        $endDate = $request->input('to_date');
        $selectedMonth = $request->input('month', date('Y-m'));

        $queryFrom = $startDate;
        $queryTo = $endDate;

        if (!$startDate && !$endDate && $selectedMonth) {
            $queryFrom = date('Y-m-01', strtotime($selectedMonth));
            $queryTo = date('Y-m-t', strtotime($selectedMonth));
        }

        // ২. এক্সেল শিটের কলাম অনুযায়ী দেশের লিস্ট
        $countries = [
            'Saudi Arab',
            'UAE',
            'Qatar',
            'Oman',
            'Malaysia',
            'Kuwait',
            'Bahrain',
            'Bangladesh',
            'Netrakona',
            'USA',
            'UK',
            'Canada',
            'Australia',
            'Others'
        ];

        // ৩. আপনার Lead মডেলের allServiceCategoriesGrouped() অনুযায়ী সঠিক সার্ভিস ক্যাটাগরি ম্যাপিং
        $serviceMappings = [
            'Ads Campaign'       => ['type' => 'order_type', 'value' => 'ads'],
            'Video Editing'      => ['type' => 'category', 'value' => 'Video Edit'],
            'Graphics Design'    => ['type' => 'category', 'value' => 'Graphics Design'],
            'SMO & SMM'          => ['type' => 'category', 'value' => 'SMO & SMM'],
            'Voice Recording'    => ['type' => 'category', 'value' => 'Voice Recording'],
            'Creative Others'    => ['type' => 'category', 'value' => 'Others Work'],
            'ERP Solutions Soft' => ['type' => 'category', 'value' => 'ERP Solutions'],
            'Ecommerce Web'      => ['type' => 'category', 'value' => 'E-commerce Management'],
            'Restaurant Web'     => ['type' => 'category', 'value' => 'Restaurant Management'],
            'Travel Agency Web'  => ['type' => 'category', 'value' => 'Travel Agency Web'],
            'Salon Web'          => ['type' => 'category', 'value' => 'Salon Management'],
            'Cleaning Service'   => ['type' => 'category', 'value' => 'Cleaning Service Web'],
            'Construction Web'   => ['type' => 'category', 'value' => 'Construction Web'],
            'Company ERP'        => ['type' => 'category', 'value' => 'Company ERP'],
            'School Web'         => ['type' => 'category', 'value' => 'School Management'],
            'Hotel Web'          => ['type' => 'category', 'value' => 'Hotel Management'],
            'App Development'    => ['type' => 'category', 'value' => 'APP Development'],
            'Custom Soft & Web'  => ['type' => 'category', 'value' => 'Custom Soft & Web'],
        ];

        $reportData = [];
        $countryTotals = array_fill_keys($countries, 0);
        $grandTotalOrders = 0;

        foreach ($serviceMappings as $displayName => $criteria) {
            $rowTotals = 0;
            $serviceData = [];

            foreach ($countries as $country) {
                $query = Order::query();

                // সার্ভিস ক্যাটাগরি বা অর্ডার টাইপ ফিল্টার
                if ($criteria['type'] === 'order_type') {
                    $query->where('order_type', $criteria['value']);
                } else {
                    $query->where('service_category', $criteria['value']);
                }

                // 💡 সঠিক রিলেশন ও ফ্লো: Order -> Customer -> Lead (current_country)
                $query->where(function ($sub) use ($country) {
                    $sub->whereHas('customer.lead', function ($lq) use ($country) {
                        if ($country === 'Saudi Arab') {
                            $lq->whereIn('current_country', ['Saudi Arab', 'Saudi Arabia', 'KSA', 'saudi arabia', 'Saudi']);
                        } elseif ($country === 'Others') {
                            $known = ['Saudi Arab', 'Saudi Arabia', 'KSA', 'UAE', 'Qatar', 'Oman', 'Malaysia', 'Kuwait', 'Bahrain', 'Bangladesh', 'Netrakona', 'USA', 'UK', 'Canada', 'Australia'];
                            $lq->whereNotIn('current_country', $known)->whereNotNull('current_country');
                        } else {
                            $lq->where('current_country', 'LIKE', '%' . $country . '%');
                        }
                    })->orWhereHas('lead', function ($lq) use ($country) {
                        if ($country === 'Saudi Arab') {
                            $lq->whereIn('current_country', ['Saudi Arab', 'Saudi Arabia', 'KSA', 'saudi arabia', 'Saudi']);
                        } elseif ($country === 'Others') {
                            $known = ['Saudi Arab', 'Saudi Arabia', 'Ksa', 'UAE', 'Qatar', 'Oman', 'Malaysia', 'Kuwait', 'Bahrain', 'Bangladesh', 'Netrakona', 'USA', 'UK', 'Canada', 'Australia'];
                            $lq->whereNotIn('current_country', $known)->whereNotNull('current_country');
                        } else {
                            $lq->where('current_country', 'LIKE', '%' . $country . '%');
                        }
                    });
                });

                // ডেট ফিল্টার (order_date অনুযায়ী)
                if ($queryFrom && $queryTo) {
                    $query->whereBetween('order_date', [$queryFrom, $queryTo]);
                }

                $count = $query->count();

                $serviceData[$country] = $count;
                $rowTotals += $count;
                $countryTotals[$country] += $count;
            }

            $serviceData['total'] = $rowTotals;
            $reportData[$displayName] = $serviceData;
            $grandTotalOrders += $rowTotals;
        }

        return view('reports.order-report', compact(
            'reportData',
            'countries',
            'countryTotals',
            'grandTotalOrders',
            'selectedMonth'
        ));
    }
}
