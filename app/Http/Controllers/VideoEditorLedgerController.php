<?php

namespace App\Http\Controllers;

use App\Models\VideoEditor;
use App\Models\VideoEditorLedger;
use App\Models\VideoEditorPayout;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VideoEditorLedgerController extends Controller
{
    /**
     * Display a listing of video editors and their ledger summaries with Carry-Forward Prev Balance.
     */
   /**
     * Display a listing of video editors and their ledger summaries.
     */
    // public function index(Request $request)
    // {
    //     $editorId  = $request->input('editor_id');
    //     $month     = $request->input('month');
    //     $startDate = $request->input('start_date');
    //     $endDate   = $request->input('end_date');

    //     // Default to current month if no filter or reset is active
    //     if (!$request->hasAny(['month', 'start_date', 'end_date', 'editor_id', 'all'])) {
    //         $month = date('Y-m');
    //     }

    //     // Determine cutoff date for Carry-Forward Prev Balance (Opening Due)
    //     $cutoffDate = null;
    //     if ($startDate) {
    //         $cutoffDate = $startDate;
    //     } elseif ($month) {
    //         $cutoffDate = $month . '-01';
    //     }

    //     $allEditors = VideoEditor::where('status', 'active')->orderBy('name')->get();

    //     $editorsQuery = VideoEditor::where('status', 'active');
    //     if ($editorId) {
    //         $editorsQuery->where('id', $editorId);
    //     }

    //     // Load ledgers for the selected period
    //     $editors = $editorsQuery->with(['ledgers' => function ($q) use ($month, $startDate, $endDate) {
    //         if ($startDate && $endDate) {
    //             $q->whereBetween('ledger_date', [$startDate, $endDate]);
    //         } elseif ($startDate) {
    //             $q->whereDate('ledger_date', $startDate);
    //         } elseif ($endDate) {
    //             $q->whereDate('ledger_date', '<=', $endDate);
    //         } elseif ($month) {
    //             $q->where('month_year', $month);
    //         }
    //         $q->latest('id');
    //     }])->orderBy('name')->get();

    //     // Calculate unpaid balance strictly BEFORE the cutoff date in a single query
    //     $prevBalances = collect();
    //     if ($cutoffDate) {
    //         $prevBalances = VideoEditorLedger::whereDate('ledger_date', '<', $cutoffDate)
    //             ->selectRaw('video_editor_id, COALESCE(SUM(receivable_amount - pay_amount), 0) as opening_due')
    //             ->groupBy('video_editor_id')
    //             ->pluck('opening_due', 'video_editor_id');
    //     }

    //     $editorSummaries = $editors->map(function ($editor) use ($prevBalances, $cutoffDate) {
    //         $ledgers = $editor->ledgers;

    //         $totalPendingSec    = $ledgers->sum('pending_second');
    //         $totalReceivableSec = $ledgers->sum('receivable_second');
    //         $totalPendingAmt    = $ledgers->sum('pending_amount');
    //         $totalReceivableAmt = $ledgers->sum('receivable_amount');
    //         $totalPaid          = $ledgers->sum('pay_amount');

    //         if ($cutoffDate) {
    //             // Filtered by Month or Date Range: Carry-Forward Prev Balance
    //             $prevBalance  = max(0, round(floatval($prevBalances[$editor->id] ?? 0), 2));
    //             $totalBalance = round($prevBalance + $totalReceivableAmt, 2);
    //         } else {
    //             // All Time (?all=1): Show last order's running prev balance as reference without double-counting
    //             $orderedLedgers = $ledgers->sortBy('id')->values();
    //             $running        = 0.00;
    //             $lastOrderPrev  = 0.00;

    //             foreach ($orderedLedgers as $l) {
    //                 $lastOrderPrev = $running;
    //                 $running = max(0, round($running + floatval($l->receivable_amount) - floatval($l->pay_amount), 2));
    //             }

    //             $prevBalance  = $lastOrderPrev;
    //             $totalBalance = round($totalReceivableAmt, 2);
    //         }

    //         $netBalance = max(0, round($totalBalance - $totalPaid, 2));

    //         return [
    //             'editor'               => $editor,
    //             'order_count'          => $ledgers->count(),
    //             'total_pending_sec'    => $totalPendingSec,
    //             'total_receivable_sec' => $totalReceivableSec,
    //             'total_pending_amt'    => $totalPendingAmt,
    //             'total_receivable_amt' => $totalReceivableAmt,
    //             'prev_balance'         => $prevBalance,
    //             'total_balance'        => $totalBalance,
    //             'total_paid'           => $totalPaid,
    //             'net_balance'          => $netBalance,
    //             'ledgers'              => $ledgers,
    //         ];
    //     });

    //     // Period label for header
    //     if ($startDate && $endDate) {
    //         $periodLabel = \Carbon\Carbon::parse($startDate)->format('d M Y') . ' - ' . \Carbon\Carbon::parse($endDate)->format('d M Y');
    //     } elseif ($startDate) {
    //         $periodLabel = \Carbon\Carbon::parse($startDate)->format('d M Y');
    //     } elseif ($month) {
    //         $periodLabel = \Carbon\Carbon::parse($month . '-01')->format('F Y');
    //     } else {
    //         $periodLabel = 'All Time';
    //     }

    //     // Excel (CSV) Export
    //     if ($request->input('export') === 'excel') {
    //         $fileName = 'video-editor-ledger-' . now()->format('Y-m-d') . '.csv';
    //         $headers = [
    //             'Content-Type'        => 'text/csv; charset=UTF-8',
    //             'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
    //         ];

    //         $callback = function () use ($editorSummaries) {
    //             $handle = fopen('php://output', 'w');
    //             fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
    //             fputcsv($handle, [
    //                 'S/N', 'Editor Name', 'Contact', 'Rate/Sec', 'Orders',
    //                 'Pending Sec', 'Receivable Sec', 'Pending Amount (BDT)',
    //                 'Receivable Amount (BDT)', 'Prev Balance (BDT)',
    //                 'Total Balance (BDT)', 'Pay Amount (BDT)', 'Net Balance (BDT)'
    //             ]);

    //             foreach ($editorSummaries as $i => $s) {
    //                 fputcsv($handle, [
    //                     $i + 1,
    //                     $s['editor']->name,
    //                     $s['editor']->whatsapp ?? $s['editor']->mobile,
    //                     $s['editor']->rate,
    //                     $s['order_count'],
    //                     $s['total_pending_sec'],
    //                     $s['total_receivable_sec'],
    //                     number_format($s['total_pending_amt'], 2, '.', ''),
    //                     number_format($s['total_receivable_amt'], 2, '.', ''),
    //                     number_format($s['prev_balance'], 2, '.', ''),
    //                     number_format($s['total_balance'], 2, '.', ''),
    //                     number_format($s['total_paid'], 2, '.', ''),
    //                     number_format($s['net_balance'], 2, '.', ''),
    //                 ]);
    //             }
    //             fclose($handle);
    //         };

    //         return response()->stream($callback, 200, $headers);
    //     }

    //     // AJAX Auto-Filter Response
    //     if ($request->ajax()) {
    //         return response()->json([
    //             'html'         => view('video_editors.ledgers.partials._table', compact('editorSummaries'))->render(),
    //             'period_label' => $periodLabel,
    //         ]);
    //     }

    //     return view('video_editors.ledgers.index', compact(
    //         'editorSummaries',
    //         'allEditors',
    //         'periodLabel',
    //         'month',
    //         'startDate',
    //         'endDate',
    //         'editorId'
    //     ));
    // }

public function index(Request $request)
    {
        $editorId  =$request->input('editor_id');
        $month     =$request->input('month');
        $startDate =$request->input('start_date');
        $endDate   =$request->input('end_date');

        // Default to current month if no filter or reset is active
        if (!$request->hasAny(['month', 'start_date', 'end_date', 'editor_id', 'all'])) {$month = date('Y-m');
        }

        // Determine cutoff date for Carry-Forward Prev Balance (Opening Due)
        $cutoffDate = null;
        if ($startDate) {
            $cutoffDate =$startDate;
        } elseif ($month) {
            $cutoffDate =$month . '-01';
        }

        $allEditors = VideoEditor::where('status', 'active')->orderBy('name')->get();

        $editorsQuery = VideoEditor::where('status', 'active');
        if ($editorId) {
            $editorsQuery->where('id',$editorId);
        }

        // Load ledgers for the selected period
        $editors =$editorsQuery->with(['ledgers' => function ($q) use ($month, $startDate,$endDate) {
            if ($startDate && $endDate) {$q->whereBetween('ledger_date', [$startDate,$endDate]);
            } elseif ($startDate) {
                $q->whereDate('ledger_date',$startDate);
            } elseif ($endDate) {
                $q->whereDate('ledger_date', '<=',$endDate);
            } elseif ($month) {
                $q->where('month_year',$month);
            }
            $q->latest('id');
        }])->orderBy('name')->get();

        // Calculate unpaid balance strictly BEFORE the cutoff date in a single query
        $prevBalances = collect();
        if ($cutoffDate) {
            $prevBalances = VideoEditorLedger::whereDate('ledger_date', '<',$cutoffDate)
                ->selectRaw('video_editor_id, COALESCE(SUM(receivable_amount - pay_amount), 0) as opening_due')
                ->groupBy('video_editor_id')
                ->pluck('opening_due', 'video_editor_id');
        }

        $editorSummaries = $editors->map(function ($editor) use ($prevBalances,$cutoffDate) {
            $ledgers =$editor->ledgers;

            $totalPendingSec    =$ledgers->sum('pending_second');
            $totalReceivableSec =$ledgers->sum('receivable_second');
            $totalPendingAmt    =$ledgers->sum('pending_amount');
            $totalReceivableAmt =$ledgers->sum('receivable_amount');
            $totalPaid          =$ledgers->sum('pay_amount');

            if ($cutoffDate) {
                // Filtered by Month or Date Range: Carry-Forward Prev Balance
                $prevBalance  = max(0, round(floatval($prevBalances[$editor->id] ?? 0), 2));$totalBalance = round($prevBalance +$totalReceivableAmt, 2);
            } else {
                // All Time (?all=1): Show last order's running prev balance as reference without double-counting
                $orderedLedgers = $ledgers->sortBy('id')->values();$running        = 0.00;
                $lastOrderPrev  = 0.00;

                foreach ($orderedLedgers as$l) {
                    $lastOrderPrev =$running;
                    $running = max(0, round($running + floatval($l->receivable_amount) - floatval($l->pay_amount), 2));
                }

                $prevBalance  =$lastOrderPrev;
                $totalBalance = round($totalReceivableAmt, 2);
            }

            $netBalance = max(0, round($totalBalance -$totalPaid, 2));

            return [
                'editor'               => $editor,
                'order_count'          => $ledgers->count(),
                'total_pending_sec'    => $totalPendingSec,
                'total_receivable_sec' => $totalReceivableSec,
                'total_pending_amt'    => $totalPendingAmt,
                'total_receivable_amt' => $totalReceivableAmt,
                'prev_balance'         => $prevBalance,
                'total_balance'        => $totalBalance,
                'total_paid'           => $totalPaid,
                'net_balance'          => $netBalance,
                'ledgers'              => $ledgers,
            ];
        });

        // Calculate Overall Card Totals (Attached to active filters)
        $cardTotals = [
            'pending_sec'    => $editorSummaries->sum('total_pending_sec'),
            'receivable_sec' => $editorSummaries->sum('total_receivable_sec'),
            'pending_amt'    => $editorSummaries->sum('total_pending_amt'),
            'receivable_amt' => $editorSummaries->sum('total_receivable_amt'),
            'prev_balance'   => $editorSummaries->sum('prev_balance'),
            'total_balance'  => $editorSummaries->sum('total_balance'),
            'total_paid'     => $editorSummaries->sum('total_paid'),
            'net_balance'    => $editorSummaries->sum('net_balance'),
            'order_count'    => $editorSummaries->sum('order_count'),
        ];

        // Calculate Today Pay and This Month Pay from Payouts table or ledgers based on filters
        $todayDate = now()->format('Y-m-d');$currentMonthYear = now()->format('Y-m');

        $payoutsQuery = VideoEditorPayout::query();
        if ($editorId) {
            $payoutsQuery->where('video_editor_id',$editorId);
        }

        $todayPay = (clone $payoutsQuery)->whereDate('payment_date',$todayDate)->sum('amount');

        $thisMonthPay = (clone$payoutsQuery)->where(function($q) use ($currentMonthYear) {
            $q->where('payment_date', 'like', "{$currentMonthYear}%");
        })->sum('amount');

        // Period label for header
        if ($startDate && $endDate) {$periodLabel = \Carbon\Carbon::parse($startDate)->format('d M Y') . ' - ' . \Carbon\Carbon::parse($endDate)->format('d M Y');
        } elseif ($startDate) {
            $periodLabel = \Carbon\Carbon::parse($startDate)->format('d M Y');
        } elseif ($month) {
            $periodLabel = \Carbon\Carbon::parse($month . '-01')->format('F Y');
        } else {
            $periodLabel = 'All Time';
        }

        // Excel (CSV) Export
        if ($request->input('export') === 'excel') {$fileName = 'video-editor-ledger-' . now()->format('Y-m-d') . '.csv';
            $headers = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            ];

            $callback = function () use ($editorSummaries) {$handle = fopen('php://output', 'w');
                fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($handle, [
                    'S/N', 'Editor Name', 'Contact', 'Rate/Sec', 'Orders',
                    'Pending Sec', 'Receivable Sec', 'Pending Amount (BDT)',
                    'Receivable Amount (BDT)', 'Prev Balance (BDT)',
                    'Total Balance (BDT)', 'Pay Amount (BDT)', 'Net Balance (BDT)'
                ]);

                foreach ($editorSummaries as $i =>$s) {
                    fputcsv($handle, [
                        $i + 1,$s['editor']->name,
                        $s['editor']->whatsapp ?? $s['editor']->mobile,
                        $s['editor']->rate,$s['order_count'],
                        $s['total_pending_sec'],$s['total_receivable_sec'],
                        number_format($s['total_pending_amt'], 2, '.', ''),
                        number_format($s['total_receivable_amt'], 2, '.', ''),
                        number_format($s['prev_balance'], 2, '.', ''),
                        number_format($s['total_balance'], 2, '.', ''),
                        number_format($s['total_paid'], 2, '.', ''),
                        number_format($s['net_balance'], 2, '.', ''),
                    ]);
                }
                fclose($handle);
            };

            return response()->stream($callback, 200,$headers);
        }

        // AJAX Auto-Filter Response (Includes Cards Data)
        if ($request->ajax()) {
            return response()->json([
                'html'         => view('video_editors.ledgers.partials._table', compact('editorSummaries'))->render(),
                'period_label' => $periodLabel,
                'cards'        => [
                    'pending_amt'    => 'BDT ' . number_format($cardTotals['pending_amt'], 2), 'pending_sub'    =>$cardTotals['pending_sec'] . 's pending work',
                    'receivable_amt' => 'BDT ' . number_format($cardTotals['receivable_amt'], 2),
                    'receivable_sub' => $cardTotals['receivable_sec'] . 's (' .$cardTotals['order_count'] . ' orders)',
                    'total_balance'  => 'BDT ' . number_format($cardTotals['total_balance'], 2),
                    'total_sub'      => 'Prev Due: BDT ' . number_format($cardTotals['prev_balance'], 2),
                    'total_paid'     => 'BDT ' . number_format($cardTotals['total_paid'], 2),
                    'today_pay'      => 'BDT ' . number_format($todayPay, 2),
                    'this_month_pay' => 'BDT ' . number_format($thisMonthPay, 2),
                    'net_balance'    => 'BDT ' . number_format($cardTotals['net_balance'], 2),
                ],
            ]);
        }

        return view('video_editors.ledgers.index', compact(
            'editorSummaries',
            'cardTotals',
            'todayPay',
            'thisMonthPay',
            'allEditors',
            'periodLabel',
            'month',
            'startDate',
            'endDate',
            'editorId'
        ));
    }


    /**
     * Show individual editor's detailed ledger history with dynamic Running Balance.
     */
    public function show(VideoEditor $videoEditor): View
    {
        // Sort oldest first to calculate accurate running Prev / Total / Net balances
        $ledgers = VideoEditorLedger::where('video_editor_id', $videoEditor->id)
            ->with('order.customer')
            ->oldest('id')
            ->get();

        $runningBalance = 0.00;
        foreach ($ledgers as $ledger) {
            $ledger->calc_prev_balance  = $runningBalance;
            $ledger->calc_total_balance = round($runningBalance + floatval($ledger->receivable_amount), 2);
            $ledger->calc_net_balance   = max(0, round($ledger->calc_total_balance - floatval($ledger->pay_amount), 2));
            $runningBalance             = $ledger->calc_net_balance;
        }

        // Reverse so latest order appears at the top of the table
        $ledgers = $ledgers->reverse()->values();

        return view('video_editors.ledgers.show', compact('videoEditor', 'ledgers'));
    }

    /**
     * Pay / Payout to the video editor with Order Amount Distribution (Latest to Oldest).
     */
    public function storePayment(Request $request, VideoEditor $videoEditor): RedirectResponse
    {
        $validated = $request->validate([
            'pay_amount'       => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'payment_method'   => ['required', 'string'],
            'notes'            => ['nullable', 'string', 'max:255'],
        ]);

        $payAmount = round(floatval($validated['pay_amount']), 2);

        // Fetch unpaid/partially-paid receivable ledgers (Latest to Oldest)
        $unpaidLedgers = VideoEditorLedger::where('video_editor_id', $videoEditor->id)
            ->whereColumn('receivable_amount', '>', 'pay_amount')
            ->latest('id')
            ->get();

        $totalDue = round($unpaidLedgers->sum(fn($l) => floatval($l->receivable_amount) - floatval($l->pay_amount)), 2);

        if ($totalDue <= 0) {
            return back()->with('error', "No receivable due balance found for {$videoEditor->name}.");
        }

        if ($payAmount > $totalDue) {
            return back()->with(
                'error',
                "Payment amount (BDT " . number_format($payAmount, 2) . ") cannot exceed total due (BDT " . number_format($totalDue, 2) . ")."
            );
        }

        DB::transaction(function () use ($unpaidLedgers, $payAmount, $validated, $videoEditor) {
            $remainingPay = $payAmount;

            foreach ($unpaidLedgers as $ledger) {
                if ($remainingPay <= 0) {
                    break;
                }

                $receivable  = floatval($ledger->receivable_amount);
                $alreadyPaid = floatval($ledger->pay_amount);
                $orderDue    = round($receivable - $alreadyPaid, 2);

                if ($orderDue <= 0) {
                    continue;
                }

                if ($remainingPay >= $orderDue) {
                    $newPaid       = $receivable;
                    $newNetBalance = 0.00;
                    $remainingPay  = round($remainingPay - $orderDue, 2);

                    $ledger->update([
                        'pay_amount'       => $newPaid,
                        'net_balance'      => $newNetBalance,
                        'order_status'     => 'Paid',
                        'transaction_date' => $validated['transaction_date'],
                        'payment_method'   => $validated['payment_method'],
                        'notes'            => trim(($ledger->notes ?? '') . " | Paid BDT " . number_format($orderDue, 2) . " via {$validated['payment_method']} ({$validated['transaction_date']})"),
                    ]);
                } else {
                    $newPaid       = round($alreadyPaid + $remainingPay, 2);
                    $newNetBalance = round($receivable - $newPaid, 2);

                    $ledger->update([
                        'pay_amount'       => $newPaid,
                        'net_balance'      => $newNetBalance,
                        'transaction_date' => $validated['transaction_date'],
                        'payment_method'   => $validated['payment_method'],
                        'notes'            => trim(($ledger->notes ?? '') . " | Partial Paid BDT " . number_format($remainingPay, 2) . " via {$validated['payment_method']} ({$validated['transaction_date']})"),
                    ]);

                    $remainingPay = 0;
                }
            }

            // Record payout audit log
            VideoEditorPayout::create([
                'payout_code'     => 'VPAY-' . date('Y') . '-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT),
                'video_editor_id' => $videoEditor->id,
                'amount'          => $payAmount,
                'payment_date'    => $validated['transaction_date'],
                'payment_method'  => $validated['payment_method'],
                'transaction_id'  => $validated['notes'] ?? null,
                'notes'           => $validated['notes'] ?? 'Direct Payout to video editor',
                'created_by'      => auth()->id() ?? 1,
            ]);
        });

        return back()->with('success', "Payment of BDT " . number_format($payAmount, 2) . " successfully distributed across {$videoEditor->name}'s orders!");
    }
}
