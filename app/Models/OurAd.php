<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurAd extends Model
{
    use HasFactory;

    protected $table = 'our_ads';

    protected $fillable = [
        'ad_no',
        'ad_date',
        'category',
        'country',
        'previous_dollar',
        'running_dollar',
        'total_dollar_cost',
        'previous_engage_q',
        'running_engage_q',
        'engage_qty',
        'cost_amount',
        'cost_per_engage',
        'created_by_id',
    ];

    protected $casts = [
        'ad_date' => 'date',
        'previous_dollar' => 'decimal:2',
        'running_dollar' => 'decimal:2',
        'total_dollar_cost' => 'decimal:2',
        'cost_amount' => 'decimal:2',
        'cost_per_engage' => 'decimal:4',
    ];

    public const CATEGORIES = [
        'Video Edit',
        'Graphics',
        'Website',
        'Others'
    ];

    public const COUNTRIES = [
        'SA',
        'UAE',
        'MY',
        'QA',
        'KW',
        'OM',
        'BH',
        'BD',
        'USA',
        'UK',
        'CA',
        'AU',
        'Oth'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
