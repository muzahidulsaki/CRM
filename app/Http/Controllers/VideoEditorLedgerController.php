<?php

namespace App\Http\Controllers;

use App\Models\VideoEditor;
use App\Models\VideoEditorLedger;
use App\Models\VideoEditorPayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoEditorLedgerController extends Controller
{
    /**
     * Display a listing of video editors and their ledger summaries.
     */
    public function index(Request $request): View
    {
        $editors = VideoEditor::where('status', 'active')->with(['ledgers' => function ($q) {
            $q->latest('id');
        }, 'payouts'])->get();

        // প্রতিটি এডিটরের বর্তমান হিসাব এক্সেল ফর্মুলা অনুযায়ী ক্যালকুলেশন
        $editorSummaries = $editors->map(function ($editor) {
            $ledgers = $editor->ledgers;

            $totalPendingSec = $ledgers->sum('pending_second');
            $totalReceivableSec = $ledgers->sum('receivable_second');
            $totalPendingAmt = $ledgers->sum('pending_amount');
            $totalReceivableAmt = $ledgers->sum('receivable_amount');

            // আলাদা payouts টেবিল থেকে মোট প্রদত্ত পেমেন্ট যোগ করা
            $totalPaid = $editor->payouts->sum('amount');

            // এক্সেল ফর্মুলা: Total Balance = Total Receivable Amount
            $totalBalance = round($totalReceivableAmt, 2);

            // এক্সেল ফর্মুলা: Net Balance = Total Balance - Total Paid
            $netBalance = max(0, $totalBalance - $totalPaid);

            // সর্বশেষ লেজার থেকে পূর্বের ব্যালেন্স বা নেট ব্যালেন্স নেওয়া
            $lastLedger = $ledgers->first();
            $prevBalance = $lastLedger ? floatval($lastLedger->prev_balance) : 0.00;

            return [
                'editor' => $editor,
                'total_pending_sec' => $totalPendingSec,
                'total_receivable_sec' => $totalReceivableSec,
                'total_pending_amt' => $totalPendingAmt,
                'total_receivable_amt' => $totalReceivableAmt,
                'prev_balance' => $prevBalance,
                'total_balance' => $totalBalance,
                'total_paid' => $totalPaid,
                'net_balance' => $netBalance,
                'ledgers' => $ledgers,
            ];
        });

        return view('video_editors.ledgers.index', compact('editorSummaries'));
    }

    /**
     * Show individual editor's detailed ledger history & transaction list
     */
    public function show(VideoEditor $videoEditor): View
    {
        // অর্ডারের লেজার ডেটা
        $ledgers = VideoEditorLedger::where('video_editor_id', $videoEditor->id)
            ->with('order.customer')
            ->latest('id')
            ->get();

        // পেআউট বা পেমেন্ট হিস্ট্রি
        $payouts = VideoEditorPayout::where('video_editor_id', $videoEditor->id)
            ->latest('id')
            ->get();

        return view('video_editors.ledgers.show', compact('videoEditor', 'ledgers', 'payouts'));
    }

    /**
     * Pay / Payout to the video editor with Order Amount Distribution (Bottom to Top / Latest to Oldest).
     */
    public function storePayment(Request $request, VideoEditor $videoEditor): RedirectResponse
    {
        $validated = $request->validate([
            'pay_amount' => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'payment_method' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $payAmount = floatval($validated['pay_amount']);
        $remainingPay = $payAmount;

        // ১. ওই এডিটরের সমস্ত আনপেইড বা রিসিভেবল লেজারগুলো নিচ থেকে ওপরের দিকে (Latest/Last order first) ফেচ করা
        $receivableLedgers = VideoEditorLedger::where('video_editor_id', $videoEditor->id)
            ->where('receivable_amount', '>', 0)
            ->latest('id') // সবার শেষের অর্ডার থেকে শুরু হবে
            ->get();

        foreach ($receivableLedgers as $ledger) {
            if ($remainingPay <= 0) {
                break;
            }

            $currentReceivable = floatval($ledger->receivable_amount);

            if ($remainingPay >= $currentReceivable) {
                // পেমেন্টের টাকা অর্ডারের চেয়ে বেশি বা সমান হলে সম্পূর্ণ অর্ডার ক্লিয়ার হয়ে যাবে
                $remainingPay -= $currentReceivable;

                $ledger->update([
                    'receivable_amount' => 0.00,
                    'pay_amount' => floatval($ledger->pay_amount) + $currentReceivable,
                    'order_status' => 'Paid',
                    'notes' => ($ledger->notes ?? '') . " | Paid BDT {$currentReceivable} via {$validated['payment_method']} ({$validated['transaction_date']})"
                ]);
            } else {
                // পেমেন্টের টাকা অর্ডারের চেয়ে কম হলে পার্শিয়ালি অ্যাডজাস্ট হবে (Second last বা আগের অর্ডারে)
                $newReceivable = $currentReceivable - $remainingPay;

                $ledger->update([
                    'receivable_amount' => $newReceivable,
                    'pay_amount' => floatval($ledger->pay_amount) + $remainingPay,
                    'notes' => ($ledger->notes ?? '') . " | Partial Paid BDT {$remainingPay} via {$validated['payment_method']} ({$validated['transaction_date']})"
                ]);

                $remainingPay = 0;
            }
        }


         // ২. আলাদা পেআউট টেবিলে ফুল পেমেন্ট রেকর্ড সংরক্ষণ করা
        VideoEditorPayout::create([
            'payout_code' => 'VPAY-' . date('Y') . '-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT),
            'video_editor_id' => $videoEditor->id,
            'amount' => $payAmount,
            'payment_date' => $validated['transaction_date'],
            'payment_method' => $validated['payment_method'],
            'transaction_id' => $validated['notes'] ?? null,
            'notes' => $validated['notes'] ?? 'Direct Payout to video editor',
            'created_by' => auth()->id() ?? 1,
        ]);

        return back()->with('success', "Payment of BDT " . number_format($payAmount, 2) . " successfully updated on editor's existing orders!");
    }
}
