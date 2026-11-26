<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherIncome extends Model
{
    use HasFactory;

    protected $table = 'other_incomes';

    protected $fillable = [
        'income_no',
        'category',
        'title',
        'amount',
        'income_date',
        'payment_method',
        'received_from',
        'received_by_id',
        'is_recurring',
        'recurring_frequency',
        'attachment_path',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'income_date' => 'date',
        'is_recurring' => 'boolean',
    ];

    public const CATEGORIES = [
        'Renew',
        'Others',
        'Loan'
    ];

    public const METHODS = [
        'Cash',
        'Bank',
        'bKash',
        'Nagad',
        'Rocket',
        'Others'
    ];

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by_id');
    }
}
