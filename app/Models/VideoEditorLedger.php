<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VideoEditorLedger extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'video_editor_ledgers';

    protected $fillable = [
        'ledger_code',
        'video_editor_id',
        'order_id',
        'month_year',
        'ledger_date',
        'per_second_rate',
        'order_status',
        'start_date',          // 🟢 নতুন যুক্ত হলো
        'complete_date',       // 🟢 নতুন যুক্ত হলো
        'project_name',        // 🟢 নতুন যুক্ত হলো
        'client_whatsapp',     // 🟢 নতুন যুক্ত হলো
        'pending_second',
        'receivable_second',
        'pending_amount',
        'receivable_amount',
        'prev_balance',
        'total_balance',
        'pay_amount',
        'net_balance',
        'transaction_date',
        'payment_method',
        'notes',
        'created_by',
    ];
    protected $casts = [
        'per_second_rate' => 'decimal:2',
        'pending_amount' => 'decimal:2',
        'receivable_amount' => 'decimal:2',
        'prev_balance' => 'decimal:2',
        'total_balance' => 'decimal:2',
        'pay_amount' => 'decimal:2',
        'net_balance' => 'decimal:2',
        'ledger_date' => 'date',
        'transaction_date' => 'date',
    ];

    // Relations
    public function videoEditor()
    {
        return $this->belongsTo(VideoEditor::class, 'video_editor_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
