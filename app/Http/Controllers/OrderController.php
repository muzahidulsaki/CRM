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
    //     $query = Order::with(['customer', 'salesPerson', 'projectManager', 'project']);

    //     if ($search = $request->input('search')) {
    //         $query->where(function ($q) use ($search) {
    //             $q->where('order_code', 'like', "%{$search}%")
    //                 ->orWhere('title', 'like', "%{$search}%")
    //                 ->orWhereHas('customer', function ($cq) use ($search) {
    //                     $cq->where('name', 'like', "%{$search}%")
    //                         ->orWhere('company_name', 'like', "%{$search}%")
    //                         ->orWhere('phone', 'like', "%{$search}%");
    //                 });
    //         });
    //     }

    //     if ($status = $request->input('status')) {
    //         $query->where('status', $status);
    //     }

    //     if ($category = $request->input('category')) {
    //         $query->where('service_category', $category);
    //     }

    //     $currentType = $request->input('type', 'all');
    //     if ($currentType !== 'all') {
    //         $query->where('order_type', $currentType);
    //     }


    //     if ($dueType = $request->input('due_type')) {
    //         if ($dueType === 'initial') {
    //             $query->where('due_amount', '>', 0);
    //         } elseif ($dueType === 'monthly') {
    //             $query->where(function ($q) {
    //                 $q->where('meta->monthly_due', '>', 0)
    //                     ->orWhere(function ($sub) {
    //                         $sub->where('meta->subscription_system', 'Monthly')
    //                             ->where('meta->subscription_fee', '>', 0);
    //                     });
    //             });
    //         } elseif ($dueType === 'yearly') {
    //             $query->where(function ($q) {
    //                 $q->where('meta->yearly_due', '>', 0)
    //                     ->orWhere(function ($sub) {
    //                         $sub->where('meta->subscription_system', 'Yearly')
    //                             ->where('meta->subscription_fee', '>', 0);
    //                     });
    //             });
    //         }
    //     }

    //     $currentType = $request->input('type', 'all');
    //     if ($currentType !== 'all') {
    //         $query->where('order_type', $currentType);
    //     }

    //     // ওয়েব ও সফটওয়্যার স্পেশাল ডিউ এবং রিনিউয়াল ফিল্টার লজিক
    //     if ($dueType = $request->input('due_type')) {
    //         $today = now()->toDateString();

    //         if ($dueType === 'initial') {
    //             $query->where('due_amount', '>', 0);
    //         } elseif ($dueType === 'today_initial') {
    //             $query->where('due_amount', '>', 0)
    //                 ->where(function ($q) use ($today) {
    //                     $q->whereDate('expected_delivery_date', $today)
    //                         ->orWhereDate('meta->initial_next_due_date', $today);
    //                 });
    //         } elseif ($dueType === 'prev_initial') {
    //             $query->where('due_amount', '>', 0)
    //                 ->where(function ($q) use ($today) {
    //                     $q->whereDate('expected_delivery_date', '<', $today)
    //                         ->orWhereDate('meta->initial_next_due_date', '<', $today);
    //                 });
    //         } elseif ($dueType === 'today_renew') {
    //             $query->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', $today)
    //                     ->orWhereDate('meta->renewal_date', $today);
    //             });
    //         } elseif ($dueType === 'prev_renew') {
    //             $query->where(function ($q) use ($today) {
    //                 $q->whereDate('meta->next_renew_date', '<', $today)
    //                     ->orWhereDate('meta->renewal_date', '<', $today);
    //             });
    //         } elseif ($dueType === 'monthly') {
    //             $query->where(function ($q) {
    //                 $q->where('meta->monthly_due', '>', 0)
    //                     ->orWhere(function ($sub) {
    //                         $sub->where('meta->subscription_system', 'Monthly')
    //                             ->where('meta->subscription_fee', '>', 0);
    //                     });
    //             });
    //         } elseif ($dueType === 'yearly') {
    //             $query->where(function ($q) {
    //                 $q->where('meta->yearly_due', '>', 0)
    //                     ->orWhere(function ($sub) {
    //                         $sub->where('meta->subscription_system', 'Yearly')
    //                             ->where('meta->subscription_fee', '>', 0);
    //                     });
    //             });
    //         }
    //     }

    //     // নতুন সাবস্ক্রিপশন সিস্টেম ফিল্টার লজিক
    //     if ($subSystem = $request->input('subscription_system')) {
    //         $query->where('meta->subscription_system', $subSystem);
    //     }

    //     // Per Page & Pagination Handler
    //     $perPageInput = $request->input('per_page', 15);
    //     if (strtolower((string)$perPageInput) === 'all') {
    //         $totalCount = (clone $query)->count();
    //         $perPageCount = max(1, $totalCount);
    //     } elseif (is_numeric($perPageInput) && intval($perPageInput) > 0) {
    //         $perPageCount = min(1000, intval($perPageInput));
    //     } else {
    //         $perPageCount = 15;
    //     }

    //     $orders = $query->orderBy('id', 'desc')->paginate($perPageCount)->withQueryString();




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

    //     // বর্তমান সার্চ ও ক্যাটাগরি ফিল্টার সহ প্রতিটি স্ট্যাটাসের সামারি ক্যালকুলেশন
    //     $statusSummaries = [];
    //     foreach ($availableStatuses as $st) {
    //         $statQuery = (clone $query)->setEagerLoads([])->where('status', $st);

    //         $statusSummaries[$st] = [
    //             'count' => (clone $statQuery)->count(),
    //             'total_amount' => (clone $statQuery)->sum('total_amount'),
    //             'paid_amount' => (clone $statQuery)->sum('paid_amount'),
    //             'due_amount' => (clone $statQuery)->sum('due_amount'),
    //         ];
    //     }

    //     $activeOrders = Order::where('status', '!=', 'Cancelled')->get();
    //     $initialDue = floatval($activeOrders->sum('due_amount'));
    //     $monthlyDue = floatval($activeOrders->sum(function ($order) {
    //         $m = $order->meta ?? [];
    //         if (isset($m['monthly_due']) && is_numeric($m['monthly_due']) && floatval($m['monthly_due']) > 0) {
    //             return floatval($m['monthly_due']);
    //         }
    //         if (($m['subscription_system'] ?? '') === 'Monthly' && !empty($m['subscription_fee'])) {
    //             return floatval($m['subscription_fee']);
    //         }
    //         return 0;
    //     }));
    //     $yearlyDue = floatval($activeOrders->sum(function ($order) {
    //         $m = $order->meta ?? [];
    //         if (isset($m['yearly_due']) && is_numeric($m['yearly_due']) && floatval($m['yearly_due']) > 0) {
    //             return floatval($m['yearly_due']);
    //         }
    //         if (($m['subscription_system'] ?? '') === 'Yearly' && !empty($m['subscription_fee'])) {
    //             return floatval($m['subscription_fee']);
    //         }
    //         return 0;
    //     }));

    //     $metrics = [
    //         'total' => Order::count(),
    //         'active' => Order::whereIn('status', ['Confirmed', 'Working', 'Under Review'])->count(),
    //         'completed' => Order::whereIn('status', ['Completed', 'Delivered'])->count(),
    //         'total_sales' => Order::where('status', '!=', 'Cancelled')->sum('total_amount'),
    //         'total_due' => $initialDue,
    //         'initial_due' => $initialDue,
    //         'monthly_due' => $monthlyDue,
    //         'yearly_due' => $yearlyDue,
    //         'creative_count' => Order::where('order_type', 'creative')->count(),
    //         'ads_count' => Order::where('order_type', 'ads')->count(),
    //         'soft_count' => Order::where('order_type', 'web_software')->count(),
    //     ];

    //     // ডাটাবেস Setting থেকে ক্যাটাগরি ফেচ করে ট্যাব অনুযায়ী ফিল্টার করা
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

    //     // সাবস্ক্রিপশন সিস্টেম অনুযায়ী কাউন্ট ও অ্যামাউন্ট ক্যালকুলেশন
    //     $subscriptionSummaries = [
    //         'one_time' => [
    //             'count' => (clone $query)->where('meta->subscription_system', 'One-Time Payment')->count(),
    //             'total' => (clone $query)->where('meta->subscription_system', 'One-Time Payment')->sum('total_amount'),
    //             'due' => (clone $query)->where('meta->subscription_system', 'One-Time Payment')->sum('due_amount'),
    //         ],
    //         'monthly' => [
    //             'count' => (clone $query)->where('meta->subscription_system', 'Monthly Subscription')->count(),
    //             'total' => (clone $query)->where('meta->subscription_system', 'Monthly Subscription')->sum('total_amount'),
    //             'due' => (clone $query)->where('meta->subscription_system', 'Monthly Subscription')->sum('due_amount'),
    //         ],
    //         'yearly' => [
    //             'count' => (clone $query)->where('meta->subscription_system', 'Yearly Subscription')->count(),
    //             'total' => (clone $query)->where('meta->subscription_system', 'Yearly Subscription')->sum('total_amount'),
    //             'due' => (clone $query)->where('meta->subscription_system', 'Yearly Subscription')->sum('due_amount'),
    //         ],
    //     ];

    //     return view('orders.index', compact('orders', 'metrics', 'serviceCategories', 'availableStatuses', 'statusSummaries', 'currentType', 'subscriptionSummaries'));
    // }

    public function index(Request $request): View
    {
        $baseQuery = Order::with(['customer', 'salesPerson', 'projectManager', 'project']);

        if ($search = $request->input('search')) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->input('status')) {
            $baseQuery->where('status', $status);
        }

        if ($category = $request->input('category')) {
            $baseQuery->where('service_category', $category);
        }

        $currentType = $request->input('type', 'all');
        if ($currentType !== 'all') {
            $baseQuery->where('order_type', $currentType);
        }

        // নতুন ও আগের রিনিউয়াল এবং ইনিশিয়াল ডিউ ফিল্টার হ্যান্ডেলিং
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

        // টেবিলের ডেটার জন্য আলাদা কুয়েরি ক্লোন (যেখানে প্যাগিনেশন এপ্লাই হবে)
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

        // স্ট্যাটাস সামারি কার্ডের জন্য ফ্রেশ ক্লোন কুয়েরি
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

        // ডিউ এবং মেট্রিকসের জন্য ফ্রেশ ক্লোন কুয়েরি
        $allFilteredOrders = (clone $baseQuery)->where('status', '!=', 'Cancelled')->get();

        $initialDue = floatval($allFilteredOrders->sum('due_amount'));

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

        $metrics = [
            'total' => Order::count(),
            'active' => Order::whereIn('status', ['Confirmed', 'Working', 'Under Review'])->count(),
            'completed' => Order::whereIn('status', ['Completed', 'Delivered'])->count(),
            'total_sales' => (clone $baseQuery)->where('status', '!=', 'Cancelled')->sum('total_amount'),
            'total_due' => $initialDue,
            'initial_due' => $initialDue,
            'monthly_due' => $monthlyDue,
            'yearly_due' => $yearlyDue,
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
            ->select('id', 'lead_code', 'token_id', 'name', 'company_name', 'phone', 'whatsapp', 'email');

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
        return [
            'id' => $c->id,
            'type' => 'customer',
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
            'customer_code' => $l->lead_code,
            'token_id' => $l->token_id,
            'name' => (!empty($l->name) && $l->name !== '-') ? $l->name : ($l->company_name ?: $l->lead_code),
            'company_name' => $l->company_name,
            'phone' => $l->phone,
            'whatsapp' => $l->whatsapp,
            'email' => $l->email,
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
            ->select('id', 'lead_code', 'token_id', 'name', 'company_name', 'phone', 'whatsapp', 'email')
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


    public function store(Request $request): RedirectResponse
    {
        $this->resolveClientSelection($request);

        $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'title' => ['required', 'string', 'max:255'],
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

        // Ads Campaign meta dollar calculations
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

        // ইউজারের সিলেক্ট করা স্ট্যাটাস ক্যাপচার করে রাখা হলো
        $requestedStatus = $request->input('status', 'Pending');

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
            'start_date' => $meta['starting_date'] ?? $request->input('start_date', $request->input('order_date')),
            'expected_delivery_date' => $meta['end_date'] ?? $request->input('expected_delivery_date'),
            'status' => $requestedStatus,
            'notes' => $request->input('notes'),
            'meta' => $meta,
        ]);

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

            // প্রজেক্ট ইনিশিয়ালাইজ হওয়ার পর ইউজারের সিলেক্ট করা স্ট্যাটাস (যেমন Pending) নিশ্চিতভাবে রি-স্টোর করা
            if ($order->fresh()->status !== $requestedStatus) {
                $order->update(['status' => $requestedStatus]);
            }
        }

        return redirect()->route('orders.index')
            ->with('success', "Order {$order->order_code} created successfully.");
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'quotation', 'lead', 'salesPerson', 'projectManager', 'project.tasks', 'clientPayments.receivedBy']);

        // শোর পেজের জন্য মেট্রিক্স ও কারেন্ট টাইপ ডিফাইন করা
        $metrics = [
            'total' => Order::count(),
            'creative_count' => Order::where('order_type', 'creative')->count(),
            'ads_count' => Order::where('order_type', 'ads')->count(),
            'soft_count' => Order::where('order_type', 'web_software')->count(),
        ];

        $currentType = $order->order_type ?? 'all';

        return view('orders.show', compact('order', 'metrics', 'currentType'));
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

    public function edit(Order $order): View
    {
        $order->load(['customer', 'clientPayments']);
        $selectedCustomer = $this->resolveOldClientOption() ?? ($order->customer ? $this->formatCustomerOption($order->customer) : null);
        $customers = $this->getRecentClientOptions();
        $users = User::where('status', 'active')->orderBy('name')->get();
        $serviceCategories = Setting::get('service_categories', []);

        $hasReceipts = $order->clientPayments->isNotEmpty();
        $receiptPaidTotal = $hasReceipts ? floatval($order->clientPayments->sum('amount')) : floatval($order->paid_amount);

        return view('orders.edit', compact('order', 'selectedCustomer', 'customers', 'users', 'serviceCategories', 'hasReceipts', 'receiptPaidTotal'));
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

    public function update(Request $request, Order $order): RedirectResponse
    {
        $this->resolveClientSelection($request);

        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'order_type' => ['required', 'in:creative,ads,web_software'],
            'title' => ['required', 'string', 'max:255'],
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

        ActivityLog::log(
            action: 'order_updated',
            description: "Order {$order->order_code} updated.",
            subject: $order,
            userId: auth()->id()
        );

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
}
