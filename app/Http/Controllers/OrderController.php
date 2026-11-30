<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\Setting;
use App\Models\User;
use App\Services\LeadService;
use App\Services\OrderService;
use App\Services\PhoneHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of orders with metrics and filters.
     */


    // public function index(Request $request): View
    // {
    //     $baseQuery = Order::with(['customer', 'salesPerson', 'projectManager', 'project']);

    //     if ($search = $request->input('search')) {
    //         $normalizedSearch = \App\Services\PhoneHelper::normalize($search);

    //         $baseQuery->where(function ($q) use ($search, $normalizedSearch) {
    //             $q->where('order_code', 'like', "%{$search}%")
    //                 ->orWhere('title', 'like', "%{$search}%")
    //                 ->orWhereHas('customer', function ($cq) use ($search, $normalizedSearch) {
    //                     $cq->where('name', 'like', "%{$search}%")
    //                         ->orWhere('company_name', 'like', "%{$search}%")
    //                         ->orWhere('phone', 'like', "%{$search}%")
    //                         ->orWhere('whatsapp', 'like', "%{$search}%");

    //                     if ($normalizedSearch) {
    //                         $cq->orWhere('normalized_phone', 'like', "%{$normalizedSearch}%")
    //                             ->orWhere('normalized_whatsapp', 'like', "%{$normalizedSearch}%");
    //                     }
    //                 });
    //         });
    //     }

    //     if ($status = $request->input('status')) {
    //         $baseQuery->where('status', $status);
    //     }

    //     if ($category = $request->input('category')) {
    //         $baseQuery->where('service_category', $category);
    //     }

    //     // 📅 Order Date Range Filter (From Date & To Date)
    //     if ($fromDate = $request->input('from_date')) {
    //         $baseQuery->whereDate('order_date', '>=', $fromDate);
    //     }

    //     if ($toDate = $request->input('to_date')) {
    //         $baseQuery->whereDate('order_date', '<=', $toDate);
    //     }

    //     // 🎯 Order Source Filter
    //     if ($orderSource = $request->input('order_source')) {
    //         $baseQuery->where('order_source', $orderSource);
    //     }

    //     $currentType = $request->input('type', 'all');
    //     if ($currentType !== 'all') {
    //         $baseQuery->where('order_type', $currentType);
    //     }


    //     // Country Filter Handler (Strictly from leads.current_country)
    //     if ($country = $request->input('country')) {
    //         $baseQuery->where(function ($q) use ($country) {
    //             // ১. অর্ডারের সাথে সরাসরি যুক্ত lead_id থেকে চেক করবে
    //             $q->whereHas('lead', function ($lq) use ($country) {
    //                 $lq->where('current_country', 'like', "%{$country}%");
    //             })
    //                 // ২. অথবা কাস্টমারের সাথে যুক্ত লিড (customer_id) থেকে চেক করবে
    //                 ->orWhereIn('customer_id', function ($sub) use ($country) {
    //                     $sub->select('customer_id')
    //                         ->from('leads')
    //                         ->whereNotNull('customer_id')
    //                         ->where('current_country', 'like', "%{$country}%");
    //                 });
    //         });
    //     }

    //     // নতুন ও আগের রিনিউয়াল এবং ইনিশিয়াল ডিউ ফিল্টার হ্যান্ডেলিং
    //     if ($dueType = $request->input('due_type')) {
    //         $today = now()->toDateString();

    //         if ($dueType === 'initial') {
    //             $baseQuery->where('due_amount', '>', 0);
    //         } elseif ($dueType === 'today_initial') {
    //             $baseQuery->where('due_amount', '>', 0)
    //                 ->where(function ($q) use ($today) {
    //                     $q->whereDate('expected_delivery_date', $today)
    //                         ->orWhereDate('meta->initial_next_due_date', $today);
    //                 });
    //         } elseif ($dueType === 'prev_initial') {
    //             $baseQuery->where('due_amount', '>', 0)
    //                 ->where(function ($q) use ($today) {
    //                     $q->whereDate('expected_delivery_date', '<', $today)
    //                         ->orWhereDate('meta->initial_next_due_date', '<', $today);
    //                 });
    //         } elseif ($dueType === 'today_renew') {
    //             $baseQuery->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', $today)
    //                     ->orWhereDate('meta->renewal_date', $today);
    //             });
    //         } elseif ($dueType === 'prev_renew') {
    //             $baseQuery->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', '<', $today)
    //                     ->orWhereDate('meta->renewal_date', '<', $today);
    //             });
    //         } elseif ($dueType === 'upcoming_renew') {
    //             $baseQuery->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->upcoming_renew_date', '>=', $today);
    //             });
    //         } elseif ($dueType === 'monthly') {
    //             $baseQuery->where(function ($q) {
    //                 $q->where('meta->monthly_due', '>', 0)
    //                     ->orWhere(function ($sub) {
    //                         $sub->where('meta->subscription_system', 'Monthly')
    //                             ->where('meta->subscription_fee', '>', 0);
    //                     });
    //             });
    //         } elseif ($dueType === 'yearly') {
    //             $baseQuery->where(function ($q) {
    //                 $q->where('meta->yearly_due', '>', 0)
    //                     ->orWhere(function ($sub) {
    //                         $sub->where('meta->subscription_system', 'Yearly')
    //                             ->where('meta->subscription_fee', '>', 0);
    //                     });
    //             });
    //         }
    //     }

    //     if ($subSystem = $request->input('subscription_system')) {
    //         $baseQuery->where('meta->subscription_system', $subSystem);
    //     }

    //     // টেবিলের ডেটার জন্য আলাদা কুয়েরি ক্লোন (যেখানে প্যাগিনেশন এপ্লাই হবে)
    //     $tableQuery = clone $baseQuery;

    //     // Per Page & Pagination Handler
    //     $perPageInput = $request->input('per_page', 15);
    //     if (strtolower((string)$perPageInput) === 'all') {
    //         $totalCount = (clone $tableQuery)->count();
    //         $perPageCount = max(1, $totalCount);
    //     } elseif (is_numeric($perPageInput) && intval($perPageInput) > 0) {
    //         $perPageCount = min(1000, intval($perPageInput));
    //     } else {
    //         $perPageCount = 15;
    //     }

    //     $orders = $tableQuery->orderBy('id', 'desc')->paginate($perPageCount)->withQueryString();

    //     $availableStatuses = match ($currentType) {
    //         'ads' => ['Pending', 'Pused', 'Active', 'Closed'],
    //         'web_software' => [
    //             'Pending',
    //             'Planning/ SRS',
    //             'On Hold',
    //             'In Development',
    //             'Testing/ QA',
    //             'Customization',
    //             'Client Review',
    //             'Modification',
    //             'Delivered',
    //             'Active',
    //             'Deactivated',
    //             'Cancel',
    //             'Support'
    //         ],
    //         'creative' => [
    //             'Pending',
    //             'Working',
    //             'Re-working',
    //             'Pused',
    //             'Complete',
    //             'Delivery',
    //             'Delay',
    //             'Closed'
    //         ],
    //         default => [
    //             'Pending',
    //             'Planning/ SRS',
    //             'On Hold',
    //             'In Development',
    //             'Testing/ QA',
    //             'Customization',
    //             'Client Review',
    //             'Modification',
    //             'Working',
    //             'Re-working',
    //             'Pused',
    //             'Complete',
    //             'Delivery',
    //             'Delivered',
    //             'Active',
    //             'Deactivated',
    //             'Cancel',
    //             'Delay',
    //             'Closed',
    //             'Support'
    //         ],
    //     };

    //     // স্ট্যাটাস সামারি কার্ডের জন্য ফ্রেশ ক্লোন কুয়েরি
    //     $statusSummaries = [];
    //     foreach ($availableStatuses as $st) {
    //         $statQuery = (clone $baseQuery)->setEagerLoads([])->where('status', $st);
    //         $statusSummaries[$st] = [
    //             'count' => (clone $statQuery)->count(),
    //             'total_amount' => (clone $statQuery)->sum('total_amount'),
    //             'paid_amount' => (clone $statQuery)->sum('paid_amount'),
    //             'due_amount' => (clone $statQuery)->sum('due_amount'),
    //         ];
    //     }

    //     // প্যাগিনেশনের বাইরে থাকা ডেটা সহ সম্পূর্ণ ফিল্টারকৃত কুয়েরির ওপর ভিত্তি করে সামারি ক্যালকুলেশন
    //     $allFilteredOrders = (clone $baseQuery)->where('status', '!=', 'Cancelled')->get();

    //     $initialDue = floatval($allFilteredOrders->sum('due_amount'));
    //     $initialCollected = floatval($allFilteredOrders->sum('paid_amount'));

    //     $monthlyDue = floatval($allFilteredOrders->sum(function ($order) {
    //         $m = $order->meta ?? [];
    //         if (isset($m['monthly_due']) && is_numeric($m['monthly_due']) && floatval($m['monthly_due']) > 0) {
    //             return floatval($m['monthly_due']);
    //         }
    //         if (($m['subscription_system'] ?? '') === 'Monthly' && !empty($m['subscription_fee'])) {
    //             return floatval($m['subscription_fee']);
    //         }
    //         return 0;
    //     }));

    //     $monthlyCollected = floatval($allFilteredOrders->sum(function ($order) {
    //         $m = $order->meta ?? [];
    //         if ((isset($m['monthly_due']) && floatval($m['monthly_due']) > 0) || ($m['subscription_system'] ?? '') === 'Monthly') {
    //             return floatval($order->paid_amount);
    //         }
    //         return 0;
    //     }));

    //     $yearlyDue = floatval($allFilteredOrders->sum(function ($order) {
    //         $m = $order->meta ?? [];
    //         if (isset($m['yearly_due']) && is_numeric($m['yearly_due']) && floatval($m['yearly_due']) > 0) {
    //             return floatval($m['yearly_due']);
    //         }
    //         if (($m['subscription_system'] ?? '') === 'Yearly' && !empty($m['subscription_fee'])) {
    //             return floatval($m['subscription_fee']);
    //         }
    //         return 0;
    //     }));

    //     $yearlyCollected = floatval($allFilteredOrders->sum(function ($order) {
    //         $m = $order->meta ?? [];
    //         if ((isset($m['yearly_due']) && floatval($m['yearly_due']) > 0) || ($m['subscription_system'] ?? '') === 'Yearly') {
    //             return floatval($order->paid_amount);
    //         }
    //         return 0;
    //     }));

    //     $metrics = [
    //         'total' => Order::count(),
    //         'active' => Order::whereIn('status', ['Confirmed', 'Working', 'Under Review'])->count(),
    //         'completed' => Order::whereIn('status', ['Completed', 'Delivered'])->count(),
    //         'total_sales' => (clone $baseQuery)->where('status', '!=', 'Cancelled')->sum('total_amount'),
    //         'total_due' => $initialDue,
    //         'initial_due' => $initialDue,
    //         'initial_collected' => $initialCollected,
    //         'monthly_due' => $monthlyDue,
    //         'monthly_collected' => $monthlyCollected,
    //         'yearly_due' => $yearlyDue,
    //         'yearly_collected' => $yearlyCollected,
    //         'creative_count' => Order::where('order_type', 'creative')->count(),
    //         'ads_count' => Order::where('order_type', 'ads')->count(),
    //         'soft_count' => Order::where('order_type', 'web_software')->count(),
    //     ];

    //     // ওয়েব ও সফটওয়্যার ট্যাবের বিশেষ ডিউ কার্ডগুলোর জন্য সামারি ও কাউন্ট ক্যালকুলেশন
    //     $today = now()->toDateString();
    //     $webQuery = Order::with(['customer'])->where('order_type', 'web_software');

    //     $webCardSummaries = [
    //         'today_initial' => [
    //             'count' => (clone $webQuery)->where('due_amount', '>', 0)->where(function ($q) use ($today) {
    //                 $q->whereDate('expected_delivery_date', $today)->orWhereDate('meta->initial_next_due_date', $today);
    //             })->count(),
    //             'total_due' => (clone $webQuery)->where('due_amount', '>', 0)->where(function ($q) use ($today) {
    //                 $q->whereDate('expected_delivery_date', $today)->orWhereDate('meta->initial_next_due_date', $today);
    //             })->sum('due_amount'),
    //             'total_collected' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('expected_delivery_date', $today)->orWhereDate('meta->initial_next_due_date', $today);
    //             })->sum('paid_amount'),
    //         ],
    //         'prev_initial' => [
    //             'count' => (clone $webQuery)->where('due_amount', '>', 0)->where(function ($q) use ($today) {
    //                 $q->whereDate('expected_delivery_date', '<', $today)->orWhereDate('meta->initial_next_due_date', '<', $today);
    //             })->count(),
    //             'total_due' => (clone $webQuery)->where('due_amount', '>', 0)->where(function ($q) use ($today) {
    //                 $q->whereDate('expected_delivery_date', '<', $today)->orWhereDate('meta->initial_next_due_date', '<', $today);
    //             })->sum('due_amount'),
    //             'total_collected' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('expected_delivery_date', '<', $today)->orWhereDate('meta->initial_next_due_date', '<', $today);
    //             })->sum('paid_amount'),
    //         ],
    //         'upcoming_renew' => [
    //             'count' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->upcoming_renew_date', '>=', $today);
    //             })->count(),
    //             'total_due' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->upcoming_renew_date', '>=', $today);
    //             })->sum('due_amount'),
    //             'total_collected' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->upcoming_renew_date', '>=', $today);
    //             })->sum('paid_amount'),
    //         ],
    //         'today_renew' => [
    //             'count' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', $today)->orWhereDate('meta->renewal_date', $today);
    //             })->count(),
    //             'total_due' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', $today)->orWhereDate('meta->renewal_date', $today);
    //             })->sum('due_amount'),
    //             'total_collected' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', $today)->orWhereDate('meta->renewal_date', $today);
    //             })->sum('paid_amount'),
    //         ],
    //         'prev_renew' => [
    //             'count' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', '<', $today)->orWhereDate('meta->renewal_date', '<', $today);
    //             })->count(),
    //             'total_due' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', '<', $today)->orWhereDate('meta->renewal_date', '<', $today);
    //             })->sum('due_amount'),
    //             'total_collected' => (clone $webQuery)->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', '<', $today)->orWhereDate('meta->renewal_date', '<', $today);
    //             })->sum('paid_amount'),
    //         ],
    //     ];

    //     $storedCategories = Setting::get('service_categories', []);
    //     if (is_string($storedCategories)) {
    //         $storedCategories = json_decode($storedCategories, true) ?? [];
    //     }

    //     $serviceCategories = match ($currentType) {
    //         'creative' => array_intersect($storedCategories, ['Video Editing', 'Graphics Design', 'SMO & SMM', 'Voice Recording', 'Creative Others', 'Other', 'Video Edit']),
    //         'ads' => array_intersect($storedCategories, ['Ads Campaign', 'Meta Ads', 'Google Ads', 'TikTok Ads', 'YouTube Ads', 'LinkedIn Ads', 'Others Ads']),
    //         'web_software' => array_diff($storedCategories, ['Video Editing', 'Graphics Design', 'SMO & SMM', 'Voice Recording', 'Creative Others', 'Ads Campaign', 'Meta Ads', 'Google Ads', 'TikTok Ads']),
    //         default => is_array($storedCategories) ? $storedCategories : []
    //     };

    //     if (empty($serviceCategories)) {
    //         $serviceCategories = $storedCategories;
    //     }

    //     $subscriptionSummaries = [
    //         'one_time' => [
    //             'count' => (clone $baseQuery)->where('meta->subscription_system', 'One-Time Payment')->count(),
    //             'total' => (clone $baseQuery)->where('meta->subscription_system', 'One-Time Payment')->sum('total_amount'),
    //             'due' => (clone $baseQuery)->where('meta->subscription_system', 'One-Time Payment')->sum('due_amount'),
    //         ],
    //         'monthly' => [
    //             'count' => (clone $baseQuery)->where('meta->subscription_system', 'Monthly Subscription')->count(),
    //             'total' => (clone $baseQuery)->where('meta->subscription_system', 'Monthly Subscription')->sum('total_amount'),
    //             'due' => (clone $baseQuery)->where('meta->subscription_system', 'Monthly Subscription')->sum('due_amount'),
    //         ],
    //         'yearly' => [
    //             'count' => (clone $baseQuery)->where('meta->subscription_system', 'Yearly Subscription')->count(),
    //             'total' => (clone $baseQuery)->where('meta->subscription_system', 'Yearly Subscription')->sum('total_amount'),
    //             'due' => (clone $baseQuery)->where('meta->subscription_system', 'Yearly Subscription')->sum('due_amount'),
    //         ],
    //     ];

    //     return view('orders.index', compact('orders', 'metrics', 'serviceCategories', 'availableStatuses', 'statusSummaries', 'currentType', 'subscriptionSummaries', 'webCardSummaries'));
    // }


    public function index(Request $request): View
    {
        $baseQuery = Order::with(['customer', 'salesPerson', 'projectManager', 'project']);

        if ($search = $request->input('search')) {
            $normalizedSearch = \App\Services\PhoneHelper::normalize($search);

            $baseQuery->where(function ($q) use ($search, $normalizedSearch) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search, $normalizedSearch) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('whatsapp', 'like', "%{$search}%");

                        if ($normalizedSearch) {
                            $cq->orWhere('normalized_phone', 'like', "%{$normalizedSearch}%")
                                ->orWhere('normalized_whatsapp', 'like', "%{$normalizedSearch}%");
                        }
                    });
            });
        }

        if ($status = $request->input('status')) {
            $baseQuery->where('status', $status);
        }

        if ($category = $request->input('category')) {
            $baseQuery->where('service_category', $category);
        }

        // 📅 Order Date Range Filter (From Date & To Date)
        if ($fromDate = $request->input('from_date')) {
            $baseQuery->whereDate('order_date', '>=', $fromDate);
        }

        if ($toDate = $request->input('to_date')) {
            $baseQuery->whereDate('order_date', '<=', $toDate);
        }

        // 🎯 Order Source Filter
        if ($orderSource = $request->input('order_source')) {
            $baseQuery->where('order_source', $orderSource);
        }

        $currentType = $request->input('type', 'all');
        if ($currentType !== 'all') {
            $baseQuery->where('order_type', $currentType);
        }

        // Country Filter Handler (Strictly from leads.current_country)
        if ($country = $request->input('country')) {
            $baseQuery->where(function ($q) use ($country) {
                // ১. অর্ডারের সাথে সরাসরি যুক্ত lead_id থেকে চেক করবে
                $q->whereHas('lead', function ($lq) use ($country) {
                    $lq->where('current_country', 'like', "%{$country}%");
                })
                    // ২. অথবা কাস্টমারের সাথে যুক্ত লিড (customer_id) থেকে চেক করবে
                    ->orWhereIn('customer_id', function ($sub) use ($country) {
                        $sub->select('customer_id')
                            ->from('leads')
                            ->whereNotNull('customer_id')
                            ->where('current_country', 'like', "%{$country}%");
                    });
            });
        }

        // রিনিউয়াল এবং ইনিশিয়াল ডিউ ফিল্টার হ্যান্ডেলিং (খালি ডেটা ফিল্টার বাদ দিয়ে)
        if ($dueType = $request->input('due_type')) {
            $today = now()->toDateString();

            if ($dueType === 'initial') {
                $baseQuery->where('due_amount', '>', 0);
            } elseif ($dueType === 'today_initial') {
                $baseQuery->where('due_amount', '>', 0)
                    ->where(function ($q) use ($today) {
                        $q->whereDate('expected_delivery_date', $today)
                            ->orWhereDate('meta->initial_next_due_date', $today);
                    });
            } elseif ($dueType === 'prev_initial') {
                $baseQuery->where('due_amount', '>', 0)
                    ->where(function ($q) use ($today) {
                        $q->whereDate('expected_delivery_date', '<', $today)
                            ->orWhereDate('meta->initial_next_due_date', '<', $today);
                    });
            } elseif ($dueType === 'today_renew') {
                $baseQuery->where(function ($q) use ($today) {
                    $q->whereDate('meta->next_renew_date', $today)
                        ->orWhereDate('meta->renewal_date', $today);
                });
            } elseif ($dueType === 'prev_renew') {
                $baseQuery->where(function ($q) use ($today) {
                    $q->whereDate('meta->next_renew_date', '<', $today)
                        ->orWhereDate('meta->renewal_date', '<', $today);
                });
            } elseif ($dueType === 'today_upcoming_renew') {
                $baseQuery->whereNotNull('meta->upcoming_renew_date')
                    ->where('meta->upcoming_renew_date', '!=', '')
                    ->whereDate('meta->upcoming_renew_date', $today);
            } elseif ($dueType === 'prev_upcoming_renew') {
                $baseQuery->whereNotNull('meta->upcoming_renew_date')
                    ->where('meta->upcoming_renew_date', '!=', '')
                    ->whereDate('meta->upcoming_renew_date', '<', $today);
            } elseif ($dueType === 'monthly') {
                $baseQuery->where(function ($q) {
                    $q->where('meta->monthly_due', '>', 0)
                        ->orWhere(function ($sub) {
                            $sub->where('meta->subscription_system', 'Monthly')
                                ->where('meta->subscription_fee', '>', 0);
                        });
                });
            } elseif ($dueType === 'yearly') {
                $baseQuery->where(function ($q) {
                    $q->where('meta->yearly_due', '>', 0)
                        ->orWhere(function ($sub) {
                            $sub->where('meta->subscription_system', 'Yearly')
                                ->where('meta->subscription_fee', '>', 0);
                        });
                });
            }
        }

        if ($subSystem = $request->input('subscription_system')) {
            $baseQuery->where('meta->subscription_system', $subSystem);
        }

        // টেবিলের ডেটার জন্য আলাদা কুয়েরি ক্লোন (যেখানে প্যাগিনেশন এপ্লাই হবে)
        $tableQuery = clone $baseQuery;

        // Per Page & Pagination Handler
        $perPageInput = $request->input('per_page', 15);
        if (strtolower((string)$perPageInput) === 'all') {
            $totalCount = (clone $tableQuery)->count();
            $perPageCount = max(1, $totalCount);
        } elseif (is_numeric($perPageInput) && intval($perPageInput) > 0) {
            $perPageCount = min(1000, intval($perPageInput));
        } else {
            $perPageCount = 15;
        }

        $orders = $tableQuery->orderBy('id', 'desc')->paginate($perPageCount)->withQueryString();

        $availableStatuses = match ($currentType) {
            'ads' => ['Pending', 'Pused', 'Active', 'Closed'],
            'web_software' => [
                'Pending',
                'Planning/ SRS',
                'On Hold',
                'In Development',
                'Testing/ QA',
                'Customization',
                'Client Review',
                'Modification',
                'Delivered',
                'Active',
                'Deactivated',
                'Cancel',
                'Support'
            ],
            'creative' => [
                'Pending',
                'Working',
                'Re-working',
                'Pused',
                'Complete',
                'Delivery',
                'Delay',
                'Closed'
            ],
            default => [
                'Pending',
                'Planning/ SRS',
                'On Hold',
                'In Development',
                'Testing/ QA',
                'Customization',
                'Client Review',
                'Modification',
                'Working',
                'Re-working',
                'Pused',
                'Complete',
                'Delivery',
                'Delivered',
                'Active',
                'Deactivated',
                'Cancel',
                'Delay',
                'Closed',
                'Support'
            ],
        };

        // স্ট্যাটাস সামারি কার্ডের জন্য ফ্রেশ ক্লোন কুয়েরি
        $statusSummaries = [];
        foreach ($availableStatuses as $st) {
            $statQuery = (clone $baseQuery)->setEagerLoads([])->where('status', $st);
            $statusSummaries[$st] = [
                'count' => (clone $statQuery)->count(),
                'total_amount' => (clone $statQuery)->sum('total_amount'),
                'paid_amount' => (clone $statQuery)->sum('paid_amount'),
                'due_amount' => (clone $statQuery)->sum('due_amount'),
            ];
        }

        // প্যাগিনেশনের বাইরে থাকা ডেটা সহ সম্পূর্ণ ফিল্টারকৃত কুয়েরির ওপর ভিত্তি করে সামারি ক্যালকুলেশন
        $allFilteredOrders = (clone $baseQuery)->where('status', '!=', 'Cancelled')->get();

        $initialDue = floatval($allFilteredOrders->sum('due_amount'));
        $initialCollected = floatval($allFilteredOrders->sum('paid_amount'));

        $monthlyDue = floatval($allFilteredOrders->sum(function ($order) {
            $m = $order->meta ?? [];
            if (isset($m['monthly_due']) && is_numeric($m['monthly_due']) && floatval($m['monthly_due']) > 0) {
                return floatval($m['monthly_due']);
            }
            if (($m['subscription_system'] ?? '') === 'Monthly' && !empty($m['subscription_fee'])) {
                return floatval($m['subscription_fee']);
            }
            return 0;
        }));

        $monthlyCollected = floatval($allFilteredOrders->sum(function ($order) {
            $m = $order->meta ?? [];
            if ((isset($m['monthly_due']) && floatval($m['monthly_due']) > 0) || ($m['subscription_system'] ?? '') === 'Monthly') {
                return floatval($order->paid_amount);
            }
            return 0;
        }));

        $yearlyDue = floatval($allFilteredOrders->sum(function ($order) {
            $m = $order->meta ?? [];
            if (isset($m['yearly_due']) && is_numeric($m['yearly_due']) && floatval($m['yearly_due']) > 0) {
                return floatval($m['yearly_due']);
            }
            if (($m['subscription_system'] ?? '') === 'Yearly' && !empty($m['subscription_fee'])) {
                return floatval($m['subscription_fee']);
            }
            return 0;
        }));

        $yearlyCollected = floatval($allFilteredOrders->sum(function ($order) {
            $m = $order->meta ?? [];
            if ((isset($m['yearly_due']) && floatval($m['yearly_due']) > 0) || ($m['subscription_system'] ?? '') === 'Yearly') {
                return floatval($order->paid_amount);
            }
            return 0;
        }));

        $metrics = [
            'total' => Order::count(),
            'active' => Order::whereIn('status', ['Confirmed', 'Working', 'Under Review'])->count(),
            'completed' => Order::whereIn('status', ['Completed', 'Delivered'])->count(),
            'total_sales' => (clone $baseQuery)->where('status', '!=', 'Cancelled')->sum('total_amount'),
            'total_due' => $initialDue,
            'initial_due' => $initialDue,
            'initial_collected' => $initialCollected,
            'monthly_due' => $monthlyDue,
            'monthly_collected' => $monthlyCollected,
            'yearly_due' => $yearlyDue,
            'yearly_collected' => $yearlyCollected,
            'creative_count' => Order::where('order_type', 'creative')->count(),
            'ads_count' => Order::where('order_type', 'ads')->count(),
            'soft_count' => Order::where('order_type', 'web_software')->count(),
        ];

        // ওয়েব ও সফটওয়্যার ট্যাবের বিশেষ ডিউ কার্ডগুলোর জন্য সামারি ও কাউন্ট ক্যালকুলেশন
        $today = now()->toDateString();
        $webQuery = Order::with(['customer'])->where('order_type', 'web_software');

        $webCardSummaries = [
            'today_initial' => [
                'count' => (clone $webQuery)->where('due_amount', '>', 0)->where(function ($q) use ($today) {
                    $q->whereDate('expected_delivery_date', $today)->orWhereDate('meta->initial_next_due_date', $today);
                })->count(),
                'total_due' => (clone $webQuery)->where('due_amount', '>', 0)->where(function ($q) use ($today) {
                    $q->whereDate('expected_delivery_date', $today)->orWhereDate('meta->initial_next_due_date', $today);
                })->sum('due_amount'),
                'total_collected' => (clone $webQuery)->where(function ($q) use ($today) {
                    $q->whereDate('expected_delivery_date', $today)->orWhereDate('meta->initial_next_due_date', $today);
                })->sum('paid_amount'),
            ],
            'prev_initial' => [
                'count' => (clone $webQuery)->where('due_amount', '>', 0)->where(function ($q) use ($today) {
                    $q->whereDate('expected_delivery_date', '<', $today)->orWhereDate('meta->initial_next_due_date', '<', $today);
                })->count(),
                'total_due' => (clone $webQuery)->where('due_amount', '>', 0)->where(function ($q) use ($today) {
                    $q->whereDate('expected_delivery_date', '<', $today)->orWhereDate('meta->initial_next_due_date', '<', $today);
                })->sum('due_amount'),
                'total_collected' => (clone $webQuery)->where(function ($q) use ($today) {
                    $q->whereDate('expected_delivery_date', '<', $today)->orWhereDate('meta->initial_next_due_date', '<', $today);
                })->sum('paid_amount'),
            ],
            'today_upcoming_renew' => [
                'count' => (clone $webQuery)->whereNotNull('meta->upcoming_renew_date')->where('meta->upcoming_renew_date', '!=', '')->whereDate('meta->upcoming_renew_date', $today)->count(),
                'total_due' => (clone $webQuery)->whereNotNull('meta->upcoming_renew_date')->where('meta->upcoming_renew_date', '!=', '')->whereDate('meta->upcoming_renew_date', $today)->sum('due_amount'),
                'total_collected' => (clone $webQuery)->whereNotNull('meta->upcoming_renew_date')->where('meta->upcoming_renew_date', '!=', '')->whereDate('meta->upcoming_renew_date', $today)->sum('paid_amount'),
            ],
            'prev_upcoming_renew' => [
                'count' => (clone $webQuery)->whereNotNull('meta->upcoming_renew_date')->where('meta->upcoming_renew_date', '!=', '')->whereDate('meta->upcoming_renew_date', '<', $today)->count(),
                'total_due' => (clone $webQuery)->whereNotNull('meta->upcoming_renew_date')->where('meta->upcoming_renew_date', '!=', '')->whereDate('meta->upcoming_renew_date', '<', $today)->sum('due_amount'),
                'total_collected' => (clone $webQuery)->whereNotNull('meta->upcoming_renew_date')->where('meta->upcoming_renew_date', '!=', '')->whereDate('meta->upcoming_renew_date', '<', $today)->sum('paid_amount'),
            ],
            'today_renew' => [
                'count' => (clone $webQuery)->where(function ($q) use ($today) {
                    $q->whereDate('meta->next_renew_date', $today)->orWhereDate('meta->renewal_date', $today);
                })->count(),
                'total_due' => (clone $webQuery)->where(function ($q) use ($today) {
                    $q->whereDate('meta->next_renew_date', $today)->orWhereDate('meta->renewal_date', $today);
                })->sum('due_amount'),
                'total_collected' => (clone $webQuery)->where(function ($q) use ($today) {
                    $q->whereDate('meta->next_renew_date', $today)->orWhereDate('meta->renewal_date', $today);
                })->sum('paid_amount'),
            ],
            'prev_renew' => [
                'count' => (clone $webQuery)->where(function ($q) use ($today) {
                    $q->whereDate('meta->next_renew_date', '<', $today)->orWhereDate('meta->renewal_date', '<', $today);
                })->count(),
                'total_due' => (clone $webQuery)->where(function ($q) use ($today) {
                    $q->whereDate('meta->next_renew_date', '<', $today)->orWhereDate('meta->renewal_date', '<', $today);
                })->sum('due_amount'),
                'total_collected' => (clone $webQuery)->where(function ($q) use ($today) {
                    $q->whereDate('meta->next_renew_date', '<', $today)->orWhereDate('meta->renewal_date', '<', $today);
                })->sum('paid_amount'),
            ],
        ];

        $storedCategories = Setting::get('service_categories', []);
        if (is_string($storedCategories)) {
            $storedCategories = json_decode($storedCategories, true) ?? [];
        }

        $serviceCategories = match ($currentType) {
            'creative' => array_intersect($storedCategories, ['Video Editing', 'Graphics Design', 'SMO & SMM', 'Voice Recording', 'Creative Others', 'Other', 'Video Edit']),
            'ads' => array_intersect($storedCategories, ['Ads Campaign', 'Meta Ads', 'Google Ads', 'TikTok Ads', 'YouTube Ads', 'LinkedIn Ads', 'Others Ads']),
            'web_software' => array_diff($storedCategories, ['Video Editing', 'Graphics Design', 'SMO & SMM', 'Voice Recording', 'Creative Others', 'Ads Campaign', 'Meta Ads', 'Google Ads', 'TikTok Ads']),
            default => is_array($storedCategories) ? $storedCategories : []
        };

        if (empty($serviceCategories)) {
            $serviceCategories = $storedCategories;
        }

        $subscriptionSummaries = [
            'one_time' => [
                'count' => (clone $baseQuery)->where('meta->subscription_system', 'One-Time Payment')->count(),
                'total' => (clone $baseQuery)->where('meta->subscription_system', 'One-Time Payment')->sum('total_amount'),
                'due' => (clone $baseQuery)->where('meta->subscription_system', 'One-Time Payment')->sum('due_amount'),
            ],
            'monthly' => [
                'count' => (clone $baseQuery)->where('meta->subscription_system', 'Monthly Subscription')->count(),
                'total' => (clone $baseQuery)->where('meta->subscription_system', 'Monthly Subscription')->sum('total_amount'),
                'due' => (clone $baseQuery)->where('meta->subscription_system', 'Monthly Subscription')->sum('due_amount'),
            ],
            'yearly' => [
                'count' => (clone $baseQuery)->where('meta->subscription_system', 'Yearly Subscription')->count(),
                'total' => (clone $baseQuery)->where('meta->subscription_system', 'Yearly Subscription')->sum('total_amount'),
                'due' => (clone $baseQuery)->where('meta->subscription_system', 'Yearly Subscription')->sum('due_amount'),
            ],
        ];

        return view('orders.index', compact('orders', 'metrics', 'serviceCategories', 'availableStatuses', 'statusSummaries', 'currentType', 'subscriptionSummaries', 'webCardSummaries'));
    }

    public function create(Request $request): View
    {
        $preselectedQuotation = $request->filled('quotation_id') ? Quotation::with(['lead', 'customer', 'items'])->find($request->input('quotation_id')) : null;
        $preselectedCustomer = null;

        if ($oldClient = $this->resolveOldClientOption()) {
            $preselectedCustomer = $oldClient;
        } elseif ($request->filled('customer_id')) {
            $cust = Customer::find($request->input('customer_id'));
            $preselectedCustomer = $cust ? $this->formatCustomerOption($cust) : null;
        } elseif ($preselectedQuotation?->customer) {
            $preselectedCustomer = $this->formatCustomerOption($preselectedQuotation->customer);
        } elseif ($request->filled('lead_id')) {
            $lead = Lead::find($request->input('lead_id'));
            if ($lead) {
                if ($lead->customer_id) {
                    $cust = Customer::find($lead->customer_id);
                    $preselectedCustomer = $cust ? $this->formatCustomerOption($cust) : null;
                } else {
                    $preselectedCustomer = $this->formatLeadOption($lead);
                }
            }
        }

        $customers = $this->getRecentClientOptions();
        $users = User::where('status', 'active')->orderBy('name')->get();
        $serviceCategories = Setting::get('service_categories', [
            'Web Development',
            'Software / ERP',
            'Video Editing',
            'Graphics Design',
            'Social Media Marketing (SMM)',
            'Digital Marketing / Ads',
            'Mobile App Development',
            'Other'
        ]);

        $orderType = $request->input('type', 'creative');

        return view('orders.create', compact('preselectedQuotation', 'preselectedCustomer', 'customers', 'users', 'serviceCategories', 'orderType'));
    }

    public function searchClients(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));

        $customerQuery = Customer::where('status', 'active')
            ->select('id', 'customer_code', 'name', 'company_name', 'phone', 'whatsapp', 'email');

        $leadQuery = Lead::whereNull('customer_id')
            ->select('id', 'lead_code', 'token_id', 'name', 'company_name', 'phone', 'whatsapp', 'email', 'lead_temperature');

        if ($q !== '') {
            $this->applyClientSearch($customerQuery, $q, ['customer_code']);
            $this->applyClientSearch($leadQuery, $q, ['lead_code', 'token_id']);
        }

        $customers = $customerQuery->latest('id')->limit(20)->get()->map(fn($c) => $this->formatCustomerOption($c));
        $leads = $leadQuery->latest('id')->limit(30)->get()->map(fn($l) => $this->formatLeadOption($l));

        return response()->json([
            'results' => $customers->concat($leads)->values(),
        ]);
    }

    private function applyClientSearch($query, string $q, array $codeColumns): void
    {
        $digits = preg_replace('/\D/', '', $q);
        $normalized = $digits !== '' ? PhoneHelper::normalize($q) : null;

        $query->where(function ($sub) use ($q, $digits, $normalized, $codeColumns) {
            $sub->where('name', 'like', "%{$q}%")
                ->orWhere('company_name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('whatsapp', 'like', "%{$q}%");

            foreach ($codeColumns as $col) {
                $sub->orWhere($col, 'like', "%{$q}%");
            }

            if ($digits !== '') {
                $sub->orWhere('normalized_phone', 'like', "%{$digits}%")
                    ->orWhere('normalized_whatsapp', 'like', "%{$digits}%");
            }
            if ($normalized && $normalized !== $digits) {
                $sub->orWhere('normalized_phone', 'like', "%{$normalized}%")
                    ->orWhere('normalized_whatsapp', 'like', "%{$normalized}%");
            }
        });
    }

    private function formatCustomerOption(Customer $c): array
    {
        $lead = Lead::where('customer_id', $c->id)->first();

        return [
            'id' => $c->id,
            'type' => 'customer',
            'lead_id' => $lead?->id,
            'lead_temperature' => $lead?->lead_temperature ?? 'Warm',
            'customer_code' => $c->customer_code,
            'name' => (!empty($c->name) && $c->name !== '-') ? $c->name : ($c->company_name ?: $c->customer_code),
            'company_name' => $c->company_name,
            'phone' => $c->phone,
            'whatsapp' => $c->whatsapp,
            'email' => $c->email,
            'badge' => 'Client',
        ];
    }

    private function formatLeadOption(Lead $l): array
    {
        return [
            'id' => 'lead_' . $l->id,
            'type' => 'lead',
            'lead_id' => $l->id,
            'customer_code' => $l->lead_code,
            'token_id' => $l->token_id,
            'name' => (!empty($l->name) && $l->name !== '-') ? $l->name : ($l->company_name ?: $l->lead_code),
            'company_name' => $l->company_name,
            'phone' => $l->phone,
            'whatsapp' => $l->whatsapp,
            'email' => $l->email,
            'lead_temperature' => $l->lead_temperature ?? 'Warm',
            'badge' => 'Lead (' . $l->lead_code . ($l->token_id ? ' / ' . $l->token_id : '') . ')',
        ];
    }

    private function getRecentClientOptions()
    {
        $customersList = Customer::where('status', 'active')
            ->select('id', 'customer_code', 'name', 'company_name', 'phone', 'whatsapp', 'email')
            ->latest('id')
            ->limit(15)
            ->get()
            ->map(fn($c) => $this->formatCustomerOption($c));



        $leadsList = Lead::whereNull('customer_id')
            ->select('id', 'lead_code', 'token_id', 'name', 'company_name', 'phone', 'whatsapp', 'email', 'lead_temperature')
            ->latest('id')
            ->limit(15)
            ->get()
            ->map(fn($l) => $this->formatLeadOption($l));

        return $customersList->concat($leadsList)->values();
    }

    private function resolveOldClientOption(): ?array
    {
        $oldCustomerId = old('customer_id');
        if (!$oldCustomerId) {
            return null;
        }

        if (is_string($oldCustomerId) && str_starts_with($oldCustomerId, 'lead_')) {
            $leadId = intval(str_replace('lead_', '', $oldCustomerId));
            $lead = Lead::find($leadId);
            return $lead ? $this->formatLeadOption($lead) : null;
        }

        if (is_numeric($oldCustomerId)) {
            $cust = Customer::find(intval($oldCustomerId));
            return $cust ? $this->formatCustomerOption($cust) : null;
        }

        return null;
    }

    private function resolveClientSelection(Request $request): void
    {
        $customerId = $request->input('customer_id');
        if (is_string($customerId) && str_starts_with($customerId, 'lead_')) {
            $leadId = intval(str_replace('lead_', '', $customerId));
            $lead = Lead::findOrFail($leadId);
            $customer = LeadService::convertToCustomer($lead, auth()->id());
            $request->merge(['customer_id' => $customer->id]);
        } elseif (!$request->filled('customer_id') && $request->filled('lead_id')) {
            $lead = Lead::findOrFail($request->input('lead_id'));
            $customer = LeadService::convertToCustomer($lead, auth()->id());
            $request->merge(['customer_id' => $customer->id]);
        }
    }


    // public function store(Request $request): RedirectResponse
    // {



    //     $this->resolveClientSelection($request);

    //     $request->validate([
    //         'customer_id' => ['required', 'exists:customers,id'],
    //         'title' => ['required', 'string', 'max:255'],
    //         'service_category' => ['required', 'string'],
    //         'total_amount' => ['required', 'numeric', 'min:0'],
    //         'paid_amount' => ['nullable', 'numeric', 'min:0'],
    //         'order_date' => ['required', 'date'],
    //         'expected_delivery_date' => ['nullable', 'date', 'after_or_equal:order_date'],
    //         'sales_person_id' => ['nullable', 'exists:users,id'],
    //         'project_manager_id' => ['nullable', 'exists:users,id'],
    //         'status' => ['required', 'string', 'max:50'],
    //     ]);

    //     $orderCode = OrderService::generateOrderCode();
    //     $total = floatval($request->input('total_amount'));
    //     $paid = floatval($request->input('paid_amount', 0));

    //     $orderType = $request->input('order_type', 'creative');
    //     $meta = $request->input('meta', []);

    //     $paymentsInput = [];
    //     if ($orderType === 'creative') {
    //         $paymentsInput = $request->input('creative_payments', $request->input('payments', []));
    //     } elseif ($orderType === 'web_software') {
    //         $paymentsInput = $request->input('soft_payments', $request->input('payments', []));
    //     }

    //     $validPayments = [];
    //     $totalPaid = 0;
    //     if ($orderType === 'ads' && $total > 0) {
    //         $validPayments[] = [
    //             'amount' => $total,
    //             'payment_date' => $request->input('order_date', now()->toDateString()),
    //             'payment_method' => $this->normalizePaymentMethod($request->input('ads_payment_method', 'Cash')),
    //             'notes' => "Full Ads Campaign payment for Order {$orderCode}",
    //         ];
    //         $totalPaid = $total;
    //     } elseif (is_array($paymentsInput) && !empty($paymentsInput)) {
    //         foreach ($paymentsInput as $p) {
    //             $pAmt = floatval($p['amount'] ?? 0);
    //             if ($pAmt > 0) {
    //                 $validPayments[] = [
    //                     'amount' => $pAmt,
    //                     'payment_date' => $p['payment_date'] ?? now()->toDateString(),
    //                     'payment_method' => $this->normalizePaymentMethod($p['payment_method'] ?? 'Cash'),
    //                     'notes' => $p['notes'] ?? null,
    //                 ];
    //                 $totalPaid += $pAmt;
    //             }
    //         }
    //     }

    //     if ($totalPaid > 0) {
    //         $paid = $totalPaid;
    //     }

    //     $due = max(0, $total - $paid);

    //     // Ads Campaign meta dollar calculations
    //     if ($orderType === 'ads') {
    //         $totalDollar = $total > 0 ? round($total / 150, 2) : 0;
    //         $previousDollar = floatval($meta['previous_dollar'] ?? 0);
    //         $runningDollar = floatval($meta['running_dollar'] ?? 0);
    //         $totalDollarCost = round($runningDollar - $previousDollar, 2);
    //         $dollarDue = round($totalDollar - $totalDollarCost, 2);

    //         $meta['total_dollar'] = number_format($totalDollar, 2, '.', '');
    //         $meta['total_dollar_cost'] = number_format($totalDollarCost, 2, '.', '');
    //         $meta['dollar_due'] = number_format($dollarDue, 2, '.', '');
    //     }

    //     // ইউজারের সিলেক্ট করা স্ট্যাটাস ক্যাপচার করে রাখা হলো
    //     $requestedStatus = $request->input('status', 'Pending');

    //     $order = Order::create([
    //         'order_code' => $orderCode,
    //         'customer_id' => $request->input('customer_id'),
    //         'quotation_id' => $request->input('quotation_id'),
    //         'sales_person_id' => $request->input('sales_person_id', auth()->id()),
    //         'project_manager_id' => $request->input('project_manager_id'),
    //         'service_category' => $request->input('service_category'),
    //         'order_type' => $orderType,
    //         'order_source' => $request->input('order_source', 'Direct'),
    //         'activity_status' => $request->input('activity_status', 'Active'),
    //         'title' => $request->input('title'),
    //         'description' => $request->input('description'),
    //         'total_amount' => $total,
    //         'paid_amount' => !empty($validPayments) ? 0 : $paid,
    //         'due_amount' => !empty($validPayments) ? $total : $due,
    //         'payment_terms' => $request->input('payment_terms'),
    //         'order_date' => $request->input('order_date'),
    //         'start_date' => $meta['starting_date'] ?? $request->input('start_date', $request->input('order_date')),
    //         'expected_delivery_date' => $meta['end_date'] ?? $request->input('expected_delivery_date'),
    //         'status' => $requestedStatus,
    //         'notes' => $request->input('notes'),
    //         'meta' => $meta,
    //     ]);

    //     if (!empty($validPayments)) {
    //         $financeService = app(\App\Services\FinanceService::class);
    //         foreach ($validPayments as $idx => $vPay) {
    //             $financeService->recordClientPayment([
    //                 'customer_id' => $order->customer_id,
    //                 'order_id' => $order->id,
    //                 'amount' => $vPay['amount'],
    //                 'payment_date' => $vPay['payment_date'],
    //                 'payment_method' => $vPay['payment_method'],
    //                 'notes' => $vPay['notes'] ?? ("Initial Payment #" . ($idx + 1) . " for Order {$order->order_code}"),
    //             ]);
    //         }
    //     }

    //     if ($quotationId = $request->input('quotation_id')) {
    //         $quotation = Quotation::find($quotationId);
    //         if ($quotation) {
    //             $quotation->update([
    //                 'status' => 'Accepted',
    //                 'converted_to_order_at' => now(),
    //             ]);
    //         }
    //     }

    //     ActivityLog::log(
    //         action: 'order_created',
    //         description: "New order created: {$order->order_code} ({$order->title}), Total: BDT " . number_format($order->total_amount, 2),
    //         subject: $order,
    //         userId: auth()->id()
    //     );

    //     if ($request->boolean('create_project')) {
    //         OrderService::createProjectFromOrder($order, $request->input('project_manager_id'));

    //         // প্রজেক্ট ইনিশিয়ালাইজ হওয়ার পর ইউজারের সিলেক্ট করা স্ট্যাটাস (যেমন Pending) নিশ্চিতভাবে রি-স্টোর করা
    //         if ($order->fresh()->status !== $requestedStatus) {
    //             $order->update(['status' => $requestedStatus]);
    //         }
    //     }

    //     return redirect()->route('orders.index')
    //         ->with('success', "Order {$order->order_code} created successfully.");
    // }



    public function store(Request $request): RedirectResponse
    {
        $this->resolveClientSelection($request);

        $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'title' => ['required', 'string', 'max:255'],
            'order_source' => ['required', 'string', 'max:100'],
            'service_category' => ['required', 'string'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'order_date' => ['required', 'date'],
            'expected_delivery_date' => ['nullable', 'date', 'after_or_equal:order_date'],
            'sales_person_id' => ['nullable', 'exists:users,id'],
            'project_manager_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        $orderCode = OrderService::generateOrderCode();
        $total = floatval($request->input('total_amount'));
        $paid = floatval($request->input('paid_amount', 0));

        $orderType = $request->input('order_type', 'creative');
        $meta = $request->input('meta', []);

        $paymentsInput = [];
        if ($orderType === 'creative') {
            $paymentsInput = $request->input('creative_payments', $request->input('payments', []));
        } elseif ($orderType === 'web_software') {
            $paymentsInput = $request->input('soft_payments', $request->input('payments', []));
        }

        $validPayments = [];
        $totalPaid = 0;
        if ($orderType === 'ads' && $total > 0) {
            $validPayments[] = [
                'amount' => $total,
                'payment_date' => $request->input('order_date', now()->toDateString()),
                'payment_method' => $this->normalizePaymentMethod($request->input('ads_payment_method', 'Cash')),
                'notes' => "Full Ads Campaign payment for Order {$orderCode}",
            ];
            $totalPaid = $total;
        } elseif (is_array($paymentsInput) && !empty($paymentsInput)) {
            foreach ($paymentsInput as $p) {
                $pAmt = floatval($p['amount'] ?? 0);
                if ($pAmt > 0) {
                    $validPayments[] = [
                        'amount' => $pAmt,
                        'payment_date' => $p['payment_date'] ?? now()->toDateString(),
                        'payment_method' => $this->normalizePaymentMethod($p['payment_method'] ?? 'Cash'),
                        'notes' => $p['notes'] ?? null,
                    ];
                    $totalPaid += $pAmt;
                }
            }
        }

        if ($totalPaid > 0) {
            $paid = $totalPaid;
        }

        $due = max(0, $total - $paid);

        if ($orderType === 'ads') {
            $totalDollar = $total > 0 ? round($total / 150, 2) : 0;
            $previousDollar = floatval($meta['previous_dollar'] ?? 0);
            $runningDollar = floatval($meta['running_dollar'] ?? 0);
            $totalDollarCost = round($runningDollar - $previousDollar, 2);
            $dollarDue = round($totalDollar - $totalDollarCost, 2);

            $meta['total_dollar'] = number_format($totalDollar, 2, '.', '');
            $meta['total_dollar_cost'] = number_format($totalDollarCost, 2, '.', '');
            $meta['dollar_due'] = number_format($dollarDue, 2, '.', '');
        }

        $requestedStatus = $request->input('status', 'Pending');
        $startDate = $meta['starting_date'] ?? $request->input('start_date', $request->input('order_date'));
        $expectedDelivery = $meta['end_date'] ?? $request->input('expected_delivery_date');

        $order = Order::create([
            'order_code' => $orderCode,
            'customer_id' => $request->input('customer_id'),
            'quotation_id' => $request->input('quotation_id'),
            'sales_person_id' => $request->input('sales_person_id', auth()->id()),
            'project_manager_id' => $request->input('project_manager_id'),
            'service_category' => $request->input('service_category'),
            'order_type' => $orderType,
            'order_source' => $request->input('order_source', 'Direct'),
            'activity_status' => $request->input('activity_status', 'Active'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'total_amount' => $total,
            'paid_amount' => !empty($validPayments) ? 0 : $paid,
            'due_amount' => !empty($validPayments) ? $total : $due,
            'payment_terms' => $request->input('payment_terms'),
            'order_date' => $request->input('order_date'),
            'start_date' => $startDate,
            'expected_delivery_date' => $expectedDelivery,
            'status' => $requestedStatus,
            'notes' => $request->input('notes'),
            'meta' => $meta,
        ]);

        // 🎬 Video Editor Ledger Sync (accurate Prev Balance & month_year)
        $this->syncVideoEditorLedger($order);

        if (!empty($validPayments)) {
            $financeService = app(\App\Services\FinanceService::class);
            foreach ($validPayments as $idx => $vPay) {
                $financeService->recordClientPayment([
                    'customer_id' => $order->customer_id,
                    'order_id' => $order->id,
                    'amount' => $vPay['amount'],
                    'payment_date' => $vPay['payment_date'],
                    'payment_method' => $vPay['payment_method'],
                    'notes' => $vPay['notes'] ?? ("Initial Payment #" . ($idx + 1) . " for Order {$order->order_code}"),
                ]);
            }
        }

        if ($quotationId = $request->input('quotation_id')) {
            $quotation = Quotation::find($quotationId);
            if ($quotation) {
                $quotation->update([
                    'status' => 'Accepted',
                    'converted_to_order_at' => now(),
                ]);
            }
        }

        ActivityLog::log(
            action: 'order_created',
            description: "New order created: {$order->order_code} ({$order->title}), Total: BDT " . number_format($order->total_amount, 2),
            subject: $order,
            userId: auth()->id()
        );

        if ($request->boolean('create_project')) {
            OrderService::createProjectFromOrder($order, $request->input('project_manager_id'));

            if ($order->fresh()->status !== $requestedStatus) {
                $order->update(['status' => $requestedStatus]);
            }
        }

        return redirect()->route('orders.index')
            ->with('success', "Order {$order->order_code} created successfully.");
    }




    public function show(Request $request, Order $order): View
    {
        $order->load(['customer', 'quotation', 'lead', 'salesPerson', 'projectManager', 'project.tasks', 'clientPayments.receivedBy']);

        $metrics = [
            'total' => Order::count(),
            'creative_count' => Order::where('order_type', 'creative')->count(),
            'ads_count' => Order::where('order_type', 'ads')->count(),
            'soft_count' => Order::where('order_type', 'web_software')->count(),
        ];

        $currentType = $order->order_type ?? 'all';

        // ইউজারের পাঠানো return_to রিকোয়েস্ট ক্যাচ করা, না থাকলে আগের পেজ বা ডিফল্ট ইনডেক্স
        $returnTo = $request->input('return_to');
        if (empty($returnTo)) {
            $prev = url()->previous();
            if ($prev && str_contains($prev, '/orders') && !str_contains($prev, '/show') && !str_contains($prev, '/edit')) {
                $returnTo = $prev;
            }
        }
        $returnTo = $returnTo ?: route('orders.index', ['type' => $currentType]);

        return view('orders.show', compact('order', 'metrics', 'currentType', 'returnTo'));
    }

    public function addPayment(Request $request, Order $order): RedirectResponse
    {

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'in:Cash,Bank,Bank Transfer,bKash,Nagad,Rocket,Card,Other'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $financeService = app(\App\Services\FinanceService::class);
        $payment = $financeService->recordClientPayment([
            'customer_id' => $order->customer_id,
            'order_id' => $order->id,
            'amount' => floatval($validated['amount']),
            'payment_date' => $validated['payment_date'],
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? ('Installment payment for Order ' . $order->order_code),
        ]);

        return back()->with('success', "Payment of BDT " . number_format($payment->amount, 2) . " recorded successfully.");
    }



    public function edit(Request $request, Order $order): View
    {
        $order->load(['customer', 'clientPayments']);

        // কাস্টমার বা লিড ডেটার সাথে লিড আইডি এবং টেম্পারেচার ফরম্যাট করা
        $selectedCustomer = $this->resolveOldClientOption() ?? ($order->customer ? $this->formatCustomerOption($order->customer) : null);

        $customers = $this->getRecentClientOptions();
        $users = User::where('status', 'active')->orderBy('name')->get();
        $serviceCategories = Setting::get('service_categories', []);

        $hasReceipts = $order->clientPayments->isNotEmpty();
        $receiptPaidTotal = $hasReceipts ? floatval($order->clientPayments->sum('amount')) : floatval($order->paid_amount);

        $returnTo = $request->input('return_to');
        if (empty($returnTo)) {
            $prev = url()->previous();
            if ($prev && str_contains($prev, '/orders') && !str_contains($prev, '/edit')) {
                $returnTo = $prev;
            }
        }
        $returnTo = $returnTo ?: route('orders.index', ['type' => $order->order_type]);

        return view('orders.edit', compact(
            'order',
            'selectedCustomer',
            'customers',
            'users',
            'serviceCategories',
            'hasReceipts',
            'receiptPaidTotal',
            'returnTo'
        ));
    }

    private function normalizePaymentMethod(?string $method): string
    {
        $method = trim((string) $method);
        if ($method === 'Bank') {
            return 'Bank Transfer';
        }
        $allowed = ['Cash', 'Bank Transfer', 'bKash', 'Nagad', 'Rocket', 'Card', 'Cheque', 'Other'];
        return in_array($method, $allowed, true) ? $method : 'Cash';
    }

    // public function update(Request $request, Order $order): RedirectResponse
    // {
    //     $this->resolveClientSelection($request);

    //     $validated = $request->validate([
    //         'customer_id' => ['required', 'exists:customers,id'],
    //         'order_type' => ['required', 'in:creative,ads,web_software'],
    //         'title' => ['required', 'string', 'max:255'],
    //         'service_category' => ['required', 'string', 'max:100'],
    //         'total_amount' => ['required', 'numeric', 'min:0'],
    //         'paid_amount' => ['nullable', 'numeric', 'min:0'],
    //         'order_date' => ['required', 'date'],
    //         'expected_delivery_date' => ['nullable', 'date'],
    //         'sales_person_id' => ['nullable', 'exists:users,id'],
    //         'project_manager_id' => ['nullable', 'exists:users,id'],
    //         'status' => ['required', 'string', 'max:50'],
    //         'notes' => ['nullable', 'string'],
    //         'meta' => ['nullable', 'array'],
    //     ]);

    //     $orderType = $validated['order_type'];
    //     $total = floatval($validated['total_amount']);

    //     $receiptTotal = floatval($order->clientPayments()->sum('amount'));
    //     $hasReceipts = $order->clientPayments()->exists();
    //     if ($orderType === 'ads') {
    //         $paid = $receiptTotal;
    //     } else {
    //         $paid = $hasReceipts ? $receiptTotal : floatval($validated['paid_amount'] ?? $order->paid_amount);
    //     }
    //     $due = max(0, $total - $paid);

    //     $incomingMeta = $request->input('meta', []);
    //     $meta = array_merge($order->meta ?? [], is_array($incomingMeta) ? $incomingMeta : []);

    //     if ($orderType === 'ads') {
    //         $totalDollar = $total > 0 ? round($total / 150, 2) : 0;
    //         $previousDollar = floatval($meta['previous_dollar'] ?? 0);
    //         $runningDollar = floatval($meta['running_dollar'] ?? 0);
    //         $totalDollarCost = round($runningDollar - $previousDollar, 2);
    //         $dollarDue = round($totalDollar - $totalDollarCost, 2);

    //         $meta['total_dollar'] = number_format($totalDollar, 2, '.', '');
    //         $meta['total_dollar_cost'] = number_format($totalDollarCost, 2, '.', '');
    //         $meta['dollar_due'] = number_format($dollarDue, 2, '.', '');
    //     }

    //     $startDate = !empty($meta['starting_date']) ? $meta['starting_date'] : $order->start_date;
    //     $expectedDelivery = $request->filled('expected_delivery_date') ? $validated['expected_delivery_date'] : (!empty($meta['end_date']) ? $meta['end_date'] : $order->expected_delivery_date);

    //     $order->update([
    //         'customer_id' => $validated['customer_id'],
    //         'order_type' => $orderType,
    //         'title' => $validated['title'],
    //         'service_category' => $validated['service_category'],
    //         'total_amount' => $total,
    //         'paid_amount' => $paid,
    //         'due_amount' => $due,
    //         'order_date' => $validated['order_date'],
    //         'start_date' => $startDate,
    //         'expected_delivery_date' => $expectedDelivery,
    //         'sales_person_id' => $validated['sales_person_id'] ?? null,
    //         'project_manager_id' => $validated['project_manager_id'] ?? null,
    //         'status' => $validated['status'],
    //         'notes' => $validated['notes'] ?? null,
    //         'meta' => $meta,
    //     ]);

    //     // ActivityLog::log(
    //     //     action: 'order_updated',
    //     //     description: "Order {$order->order_code} updated.",
    //     //     subject: $order,
    //     //     userId: auth()->id()
    //     // );

    //     ActivityLog::log(
    //         action: 'order_updated',
    //         description: "Order {$order->order_code} updated.",
    //         subject: $order,
    //         userId: auth()->id()
    //     );

    //     // যদি ফিল্টার করা URL থাকে তবে হুবহু সেখানেই ব্যাক করবে
    //     $returnTo = $request->input('return_to');
    //     if (!empty($returnTo) && filter_var($returnTo, FILTER_VALIDATE_URL)) {
    //         return redirect($returnTo)
    //             ->with('success', "Order {$order->order_code} updated successfully.");
    //     }

    //     return redirect()->route('orders.index', ['type' => $order->order_type])
    //         ->with('success', "Order {$order->order_code} updated successfully.");
    // }



    public function update(Request $request, Order $order): RedirectResponse
    {
        $this->resolveClientSelection($request);

        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'order_type' => ['required', 'in:creative,ads,web_software'],
            'title' => ['required', 'string', 'max:255'],
            'order_source' => ['required', 'string', 'max:100'],
            'service_category' => ['required', 'string', 'max:100'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'order_date' => ['required', 'date'],
            'expected_delivery_date' => ['nullable', 'date'],
            'sales_person_id' => ['nullable', 'exists:users,id'],
            'project_manager_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'meta' => ['nullable', 'array'],
        ]);

        $orderType = $validated['order_type'];
        $total = floatval($validated['total_amount']);

        $receiptTotal = floatval($order->clientPayments()->sum('amount'));
        $hasReceipts = $order->clientPayments()->exists();
        if ($orderType === 'ads') {
            $paid = $receiptTotal;
        } else {
            $paid = $hasReceipts ? $receiptTotal : floatval($validated['paid_amount'] ?? $order->paid_amount);
        }
        $due = max(0, $total - $paid);

        $incomingMeta = $request->input('meta', []);
        $meta = array_merge($order->meta ?? [], is_array($incomingMeta) ? $incomingMeta : []);

        if ($orderType === 'ads') {
            $totalDollar = $total > 0 ? round($total / 150, 2) : 0;
            $previousDollar = floatval($meta['previous_dollar'] ?? 0);
            $runningDollar = floatval($meta['running_dollar'] ?? 0);
            $totalDollarCost = round($runningDollar - $previousDollar, 2);
            $dollarDue = round($totalDollar - $totalDollarCost, 2);

            $meta['total_dollar'] = number_format($totalDollar, 2, '.', '');
            $meta['total_dollar_cost'] = number_format($totalDollarCost, 2, '.', '');
            $meta['dollar_due'] = number_format($dollarDue, 2, '.', '');
        }

        $startDate = !empty($meta['starting_date']) ? $meta['starting_date'] : $order->start_date;
        $expectedDelivery = $request->filled('expected_delivery_date') ? $validated['expected_delivery_date'] : (!empty($meta['end_date']) ? $meta['end_date'] : $order->expected_delivery_date);

        $order->update([
            'customer_id' => $validated['customer_id'],
            'order_type' => $orderType,
            'title' => $validated['title'],
            'order_source' => $validated['order_source'],
            'service_category' => $validated['service_category'],
            'total_amount' => $total,
            'paid_amount' => $paid,
            'due_amount' => $due,
            'order_date' => $validated['order_date'],
            'start_date' => $startDate,
            'expected_delivery_date' => $expectedDelivery,
            'sales_person_id' => $validated['sales_person_id'] ?? null,
            'project_manager_id' => $validated['project_manager_id'] ?? null,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'meta' => $meta,
        ]);

        // 🎬 Video Editor Ledger Sync (accurate Prev Balance, month_year & Paid status)
        $order->refresh();
        $this->syncVideoEditorLedger($order);

        ActivityLog::log(
            action: 'order_updated',
            description: "Order {$order->order_code} updated.",
            subject: $order,
            userId: auth()->id()
        );

        $returnTo = $request->input('return_to');
        if (!empty($returnTo) && filter_var($returnTo, FILTER_VALIDATE_URL)) {
            return redirect($returnTo)
                ->with('success', "Order {$order->order_code} updated successfully.");
        }

        return redirect()->route('orders.index', ['type' => $order->order_type])
            ->with('success', "Order {$order->order_code} updated successfully.");
    }

    public function initializeProject(Request $request, Order $order): RedirectResponse
    {
        if ($order->project) {
            return redirect()->route('projects.show', $order->project);
        }
        $project = OrderService::createProjectFromOrder($order, $request->input('project_manager_id'));
        return redirect()->route('projects.show', $project)
            ->with('success', "Project {$project->project_code} initialized successfully!");
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate(['status' => ['required', 'string', 'max:50']]);
        $old = $order->status;
        $order->status = $request->input('status');
        $order->save();

        // 🎬 Video Editor Ledger Sync on quick status change
        $this->syncVideoEditorLedger($order);

        ActivityLog::log(
            action: 'order_status_updated',
            description: "Order {$order->order_code} status: '{$old}' -> '{$order->status}'",
            subject: $order,
            userId: auth()->id()
        );

        return back()->with('success', 'Order status updated successfully.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $code = $order->order_code;

        // 🎬 অর্ডার ডিলিট হলে ওই অর্ডারের ভিডিও এডিটর লেজার এন্ট্রিও ডিলিট করা
        \App\Models\VideoEditorLedger::where('order_id', $order->id)->delete();

        $order->delete();

        ActivityLog::log(
            action: 'order_deleted',
            description: "Order {$code} deleted.",
            subject: null,
            userId: auth()->id()
        );

        return redirect()->route('orders.index')
            ->with('success', "Order {$code} deleted successfully.");
    }

    public function recordRefund(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $financeService = app(\App\Services\FinanceService::class);

        // রিফান্ড বা টাকা ফেরত দেওয়ার জন্য অ্যামাউন্টটি নেগেটিভ (-amount) হিসেবে এন্ট্রি করা হবে
        $financeService->recordClientPayment([
            'customer_id' => $order->customer_id,
            'order_id' => $order->id,
            'amount' => -abs(floatval($validated['amount'])),
            'payment_date' => $validated['payment_date'],
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? ('Refund issued for Order ' . $order->order_code),
        ]);

        ActivityLog::log(
            action: 'order_refunded',
            description: "Refund of BDT " . number_format($validated['amount'], 2) . " issued for Order {$order->order_code}",
            subject: $order,
            userId: auth()->id()
        );

        return back()->with('success', "Refund of BDT " . number_format($validated['amount'], 2) . " processed successfully.");
    }

    public function updateLeadTemperature(Request $request): JsonResponse
    {
        $request->validate([
            'lead_id' => ['required', 'integer'],
            'lead_temperature' => ['required', 'string'],
        ]);

        $lead = Lead::find($request->input('lead_id'));
        if ($lead) {
            $lead->update(['lead_temperature' => $request->input('lead_temperature')]);

            \App\Models\ActivityLog::log(
                action: 'lead_temperature_updated',
                description: "Lead {$lead->lead_code} temperature updated to '{$lead->lead_temperature}' from Order creation page.",
                subject: $lead,
                userId: auth()->id()
            );

            return response()->json(['success' => true, 'message' => 'Temperature updated successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'Lead not found.'], 404);
    }

    private function syncVideoEditorLedger(Order $order): void
    {
        $meta = $order->meta ?? [];

        if ($order->order_type !== 'creative' || !in_array($order->service_category, ['Video Edit', 'Video Editing'])) {
            \App\Models\VideoEditorLedger::where('order_id', $order->id)->delete();
            return;
        }

        $editorName   = $meta['service_provider'] ?? null;
        $videoSeconds = intval($meta['second'] ?? 0);

        if (!$editorName || $videoSeconds <= 0) {
            \App\Models\VideoEditorLedger::where('order_id', $order->id)->delete();
            return;
        }

        $editor = \App\Models\VideoEditor::where('name', $editorName)->first();
        if (!$editor) {
            return;
        }

        $existingLedger = \App\Models\VideoEditorLedger::where('order_id', $order->id)->first();

        // 💡 মূল সমাধান: যদি আগের লেজার এন্ট্রি থাকে, তবে তার পুরোনো রেটটিই ধরে রাখবে।
        // নতুন অর্ডার হলে এডিটরের বর্তমান রেট ফিক্স হয়ে যাবে।
        $ratePerSec = $existingLedger ? floatval($existingLedger->per_second_rate) : floatval($editor->rate);

        $isReceivable  = in_array($order->status, ['Delivery', 'Delivered', 'Delay', 'Closed']);
        $pendingSec    = $isReceivable ? 0 : $videoSeconds;
        $receivableSec = $isReceivable ? $videoSeconds : 0;

        $pendingAmt    = round($pendingSec * $ratePerSec, 2);
        $receivableAmt = round($receivableSec * $ratePerSec, 2);

        // ওই অর্ডার বাদে এডিটরের বর্তমান মোট আনপেইড বকেয়া (Prev Balance)
        $prevBalance = max(0, round(
            floatval(\App\Models\VideoEditorLedger::where('video_editor_id', $editor->id)
                ->where('order_id', '!=', $order->id)
                ->selectRaw('COALESCE(SUM(receivable_amount - pay_amount), 0) as due')
                ->value('due') ?? 0),
            2
        ));

        $existingPaid   = $existingLedger ? floatval($existingLedger->pay_amount) : 0.00;
        $ledgerDate     = $order->order_date ? \Carbon\Carbon::parse($order->order_date)->toDateString() : now()->toDateString();
        $monthYear      = \Carbon\Carbon::parse($ledgerDate)->format('Y-m');

        $totalBalance = round($prevBalance + $receivableAmt, 2);
        $netBalance   = max(0, round($totalBalance - $existingPaid, 2));

        $ledgerStatus = ($existingPaid > 0 && $receivableAmt > 0 && $existingPaid >= $receivableAmt)
            ? 'Paid'
            : $order->status;

        $customer = $order->customer;

        \App\Models\VideoEditorLedger::updateOrCreate(
            ['order_id' => $order->id],
            [
                'ledger_code'       => $existingLedger?->ledger_code ?? ('VEL-' . date('Y') . '-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT)),
                'video_editor_id'   => $editor->id,
                'month_year'        => $monthYear,
                'ledger_date'       => $ledgerDate,
                'per_second_rate'   => $ratePerSec, // স্ট্যাটিক রেট লক করা হলো
                'order_status'      => $ledgerStatus,
                'start_date'        => $order->start_date,
                'complete_date'     => $order->expected_delivery_date,
                'project_name'      => $order->title,
                'client_whatsapp'   => $customer->whatsapp ?? $customer->phone ?? null,
                'pending_second'    => $pendingSec,
                'receivable_second' => $receivableSec,
                'pending_amount'    => $pendingAmt,
                'receivable_amount' => $receivableAmt,
                'prev_balance'      => $prevBalance,
                'total_balance'     => $totalBalance,
                'pay_amount'        => $existingPaid,
                'net_balance'       => $netBalance,
                'created_by'        => $existingLedger?->created_by ?? (auth()->id() ?? 1),
                'notes'             => $existingLedger?->notes ?? "Auto ledger entry for Order #{$order->order_code}",
            ]
        );
    }
}
