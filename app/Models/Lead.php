<?php

namespace App\Models;

use App\Services\PhoneHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lead_code',
        'token_id',
        'customer_id',
        'name',
        'company_name',
        'business_type',
        'email',
        'email_status',
        'phone',
        'normalized_phone',
        'whatsapp',
        'normalized_whatsapp',
        'whatsapp_status',
        'imo_number',
        'messenger_link',
        'messenger_status',
        'address',
        'city',
        'country',
        'current_country',
        'business_country',
        'google_maps_link',
        'website',
        'facebook',
        'instagram',
        'youtube',
        'tiktok',
        'twitter',
        'snapchat',
        'linkedin',
        'other_socials',
        'followup_comment',
        'followup_first_date',
        'followup_last_date',
        'followup_next_month',
        'followup_next_date',
        'meeting_platform',
        'next_meeting_datetime',
        'srs_status',
        'srs_number',
        'interested_products',
        'why_not_order',
        'potential_order',
        'retentions_marketing',
        'repeat_marketing',
        'lead_source',
        'interested_service',
        'budget',
        'discussed_amount',
        'lead_temperature',
        'lead_status',
        'assigned_to',
        'expected_work_date',
        'last_contact_date',
        'next_followup_date',
        'lost_reason',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'discussed_amount' => 'decimal:2',
        'expected_work_date' => 'date',
        'last_contact_date' => 'datetime',
        'next_followup_date' => 'datetime',
        'followup_first_date' => 'date',
        'followup_last_date' => 'date',
        'followup_next_date' => 'date',
        'next_meeting_datetime' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function ($lead) {
            $lead->normalized_phone = PhoneHelper::normalize($lead->phone) ?? '';
            if (!empty($lead->whatsapp)) {
                $lead->normalized_whatsapp = PhoneHelper::normalize($lead->whatsapp);
            }

            // Two-way synchronization between next_followup_date and followup_next_date
            if ($lead->isDirty('followup_next_date') && !$lead->isDirty('next_followup_date')) {
                $lead->next_followup_date = $lead->followup_next_date ? \Carbon\Carbon::parse($lead->followup_next_date) : null;
            } elseif ($lead->isDirty('next_followup_date') && !$lead->isDirty('followup_next_date')) {
                $lead->followup_next_date = $lead->next_followup_date ? \Carbon\Carbon::parse($lead->next_followup_date)->format('Y-m-d') : null;
            } elseif (!$lead->exists) {
                if ($lead->followup_next_date && !$lead->next_followup_date) {
                    $lead->next_followup_date = \Carbon\Carbon::parse($lead->followup_next_date);
                } elseif ($lead->next_followup_date && !$lead->followup_next_date) {
                    $lead->followup_next_date = \Carbon\Carbon::parse($lead->next_followup_date)->format('Y-m-d');
                }
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(LeadFollowUp::class)->orderBy('scheduled_at', 'desc');
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class)->orderBy('id', 'desc');
    }

    public function getFormattedPhoneAttribute(): string
    {
        return PhoneHelper::formatDisplay($this->phone);
    }

    public function getTemperatureBadgeClassAttribute(): string
    {
        return match ($this->lead_temperature) {
            'Will Pay' => 'bg-emerald-100 text-emerald-800 border-emerald-300 dark:bg-emerald-900/30 dark:text-emerald-400',
            'Hot' => 'bg-rose-100 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-400',
            'Warm' => 'bg-amber-100 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-400',
            'Cold' => 'bg-sky-100 text-sky-700 border-sky-200 dark:bg-sky-900/30 dark:text-sky-400',
            default => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->lead_status) {
            'New' => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400',
            'Contacted' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
            'Interested' => 'bg-cyan-100 text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-400',
            'Meeting/Demo' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
            'Proposal Sent' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
            'Negotiation' => 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400',
            'Won' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
            'Lost' => 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400',
            default => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
        };
    }

    /**
     * All 23 service categories grouped across Creative, Ads, and Web & Software formats.
     */
    public static function allServiceCategoriesGrouped(): array
    {
        return [
            'Creative Services' => [
                'Video Edit',
                'Graphics Design',
                'SMO & SMM',
                'Voice Recording',
                'Others Work',
            ],
            'Ads Campaign' => [
                'Meta Ads',
                'TikTok Ads',
                'YouTube Ads',
                'LinkedIn Ads',
                'Google Ads',
                'Others Ads',
            ],
            'Soft & Web Develop' => [
                'ERP Solutions',
                'E-commerce Management',
                'Restaurant Management',
                'Travel Agency Web',
                'Salon Management',
                'Cleaning Service Web',
                'Construction Web',
                'Company ERP',
                'School Management',
                'Hotel Management',
                'APP Development',
                'Custom Soft & Web',
            ],
        ];
    }

    /**
     * Mapping for badge label and color for all services.
     */
    public static function serviceCategoryBadgeMap(): array
    {
        return [
            'Video Edit' => ['short' => 'Video', 'color' => 'bg-purple-100 text-purple-800'],
            'Graphics Design' => ['short' => 'Design', 'color' => 'bg-pink-100 text-pink-800'],
            'SMO & SMM' => ['short' => 'SMM', 'color' => 'bg-sky-100 text-sky-800'],
            'Voice Recording' => ['short' => 'Voice', 'color' => 'bg-amber-100 text-amber-800'],
            'Others Work' => ['short' => 'Creative Other', 'color' => 'bg-gray-100 text-gray-700'],

            'Meta Ads' => ['short' => 'Meta Ads', 'color' => 'bg-blue-100 text-blue-800'],
            'TikTok Ads' => ['short' => 'TikTok Ads', 'color' => 'bg-rose-100 text-rose-800'],
            'YouTube Ads' => ['short' => 'YT Ads', 'color' => 'bg-red-100 text-red-800'],
            'LinkedIn Ads' => ['short' => 'In Ads', 'color' => 'bg-cyan-100 text-cyan-800'],
            'Google Ads' => ['short' => 'Google Ads', 'color' => 'bg-amber-100 text-amber-800'],
            'Others Ads' => ['short' => 'Ads Other', 'color' => 'bg-orange-100 text-orange-800'],

            'ERP Solutions' => ['short' => 'ERP', 'color' => 'bg-indigo-100 text-indigo-800'],
            'E-commerce Management' => ['short' => 'E-com', 'color' => 'bg-emerald-100 text-emerald-800'],
            'Restaurant Management' => ['short' => 'Restaurant', 'color' => 'bg-orange-100 text-orange-800'],
            'Travel Agency Web' => ['short' => 'Travel', 'color' => 'bg-teal-100 text-teal-800'],
            'Salon Management' => ['short' => 'Salon', 'color' => 'bg-fuchsia-100 text-fuchsia-800'],
            'Cleaning Service Web' => ['short' => 'Cleaning', 'color' => 'bg-cyan-100 text-cyan-800'],
            'Construction Web' => ['short' => 'Construction', 'color' => 'bg-yellow-100 text-yellow-800'],
            'Company ERP' => ['short' => 'Company ERP', 'color' => 'bg-indigo-100 text-indigo-800'],
            'School Management' => ['short' => 'School', 'color' => 'bg-blue-100 text-blue-800'],
            'Hotel Management' => ['short' => 'Hotel', 'color' => 'bg-emerald-100 text-emerald-800'],
            'APP Development' => ['short' => 'App', 'color' => 'bg-violet-100 text-violet-800'],
            'Custom Soft & Web' => ['short' => 'Custom Web', 'color' => 'bg-slate-100 text-slate-800'],
        ];
    }

    /**
     * Resolve short badge info and color for any category string.
     */
    public static function getBadgeInfoForCategory(?string $category): array
    {
        $raw = trim((string)$category);
        if ($raw === '') {
            return ['short' => 'Order', 'color' => 'bg-slate-100 text-slate-700', 'full_name' => 'Unknown'];
        }

        $map = self::serviceCategoryBadgeMap();
        if (isset($map[$raw])) {
            return array_merge($map[$raw], ['full_name' => $raw]);
        }

        $catLower = strtolower($raw);
        foreach ($map as $key => $info) {
            if (strtolower($key) === $catLower) {
                return array_merge($info, ['full_name' => $key]);
            }
        }

        if (str_contains($catLower, 'meta')) return ['short' => 'Meta Ads', 'color' => 'bg-blue-100 text-blue-800', 'full_name' => $raw];
        if (str_contains($catLower, 'tiktok')) return ['short' => 'TikTok Ads', 'color' => 'bg-rose-100 text-rose-800', 'full_name' => $raw];
        if (str_contains($catLower, 'youtube') || str_contains($catLower, 'yt')) return ['short' => 'YT Ads', 'color' => 'bg-red-100 text-red-800', 'full_name' => $raw];
        if (str_contains($catLower, 'google')) return ['short' => 'Google Ads', 'color' => 'bg-amber-100 text-amber-800', 'full_name' => $raw];
        if (str_contains($catLower, 'linkedin')) return ['short' => 'In Ads', 'color' => 'bg-cyan-100 text-cyan-800', 'full_name' => $raw];
        if (str_contains($catLower, 'ad')) return ['short' => 'Ads', 'color' => 'bg-amber-100 text-amber-800', 'full_name' => $raw];

        if (str_contains($catLower, 'erp')) return ['short' => 'ERP', 'color' => 'bg-indigo-100 text-indigo-800', 'full_name' => $raw];
        if (str_contains($catLower, 'e-com') || str_contains($catLower, 'ecommerce')) return ['short' => 'E-com', 'color' => 'bg-emerald-100 text-emerald-800', 'full_name' => $raw];
        if (str_contains($catLower, 'restaurant')) return ['short' => 'Restaurant', 'color' => 'bg-orange-100 text-orange-800', 'full_name' => $raw];
        if (str_contains($catLower, 'salon')) return ['short' => 'Salon', 'color' => 'bg-fuchsia-100 text-fuchsia-800', 'full_name' => $raw];
        if (str_contains($catLower, 'travel')) return ['short' => 'Travel', 'color' => 'bg-teal-100 text-teal-800', 'full_name' => $raw];
        if (str_contains($catLower, 'app')) return ['short' => 'App', 'color' => 'bg-violet-100 text-violet-800', 'full_name' => $raw];
        if (str_contains($catLower, 'cleaning')) return ['short' => 'Cleaning', 'color' => 'bg-cyan-100 text-cyan-800', 'full_name' => $raw];
        if (str_contains($catLower, 'construction')) return ['short' => 'Construction', 'color' => 'bg-yellow-100 text-yellow-800', 'full_name' => $raw];
        if (str_contains($catLower, 'school')) return ['short' => 'School', 'color' => 'bg-blue-100 text-blue-800', 'full_name' => $raw];
        if (str_contains($catLower, 'hotel')) return ['short' => 'Hotel', 'color' => 'bg-emerald-100 text-emerald-800', 'full_name' => $raw];
        if (str_contains($catLower, 'video')) return ['short' => 'Video', 'color' => 'bg-purple-100 text-purple-800', 'full_name' => $raw];
        if (str_contains($catLower, 'graphic') || str_contains($catLower, 'design')) return ['short' => 'Design', 'color' => 'bg-pink-100 text-pink-800', 'full_name' => $raw];
        if (str_contains($catLower, 'smm') || str_contains($catLower, 'smo')) return ['short' => 'SMM', 'color' => 'bg-sky-100 text-sky-800', 'full_name' => $raw];
        if (str_contains($catLower, 'voice')) return ['short' => 'Voice', 'color' => 'bg-amber-100 text-amber-800', 'full_name' => $raw];
        if (str_contains($catLower, 'web') || str_contains($catLower, 'soft')) return ['short' => 'Web/Soft', 'color' => 'bg-blue-100 text-blue-800', 'full_name' => $raw];

        return ['short' => \Illuminate\Support\Str::limit($raw, 12), 'color' => 'bg-slate-100 text-slate-700', 'full_name' => $raw];
    }

    /**
     * Compute real-time count of prior orders for this lead/customer
     */
    public function getExistingOrderCountsAttribute(): array
    {
        $customerIds = [];
        if ($this->customer_id) {
            $customerIds[] = $this->customer_id;
        }

        $phones = array_filter([$this->phone, $this->normalized_phone, $this->whatsapp, $this->normalized_whatsapp]);
        if (!empty($phones)) {
            $matchedCustomerIds = Customer::where(function ($q) use ($phones) {
                $q->whereIn('phone', $phones)
                  ->orWhereIn('normalized_phone', $phones)
                  ->orWhereIn('whatsapp', $phones)
                  ->orWhereIn('normalized_whatsapp', $phones);
            })->pluck('id')->toArray();
            $customerIds = array_unique(array_merge($customerIds, $matchedCustomerIds));
        }

        $orders = Order::query()->where(function ($q) use ($customerIds) {
            $q->where('lead_id', $this->id);
            if (!empty($customerIds)) {
                $q->orWhereIn('customer_id', $customerIds);
            }
        })->get(['id', 'service_category']);

        $items = [];
        $legacyCounts = [
            'erp' => 0,
            'website' => 0,
            'video' => 0,
            'graphics' => 0,
            'smm' => 0,
            'ads' => 0,
            'others' => 0,
        ];

        foreach ($orders as $order) {
            $cat = $order->service_category ?? 'Others Work';
            $badgeInfo = self::getBadgeInfoForCategory($cat);
            $short = $badgeInfo['short'];

            if (!isset($items[$short])) {
                $items[$short] = [
                    'short' => $short,
                    'full_name' => $badgeInfo['full_name'],
                    'color' => $badgeInfo['color'],
                    'count' => 0,
                ];
            }
            $items[$short]['count']++;

            $catLower = strtolower($cat);
            if (str_contains($catLower, 'erp') || str_contains($catLower, 'software')) {
                $legacyCounts['erp']++;
            } elseif (str_contains($catLower, 'web')) {
                $legacyCounts['website']++;
            } elseif (str_contains($catLower, 'video')) {
                $legacyCounts['video']++;
            } elseif (str_contains($catLower, 'graphic')) {
                $legacyCounts['graphics']++;
            } elseif (str_contains($catLower, 'smm') || str_contains($catLower, 'social')) {
                $legacyCounts['smm']++;
            } elseif (str_contains($catLower, 'ad')) {
                $legacyCounts['ads']++;
            } else {
                $legacyCounts['others']++;
            }
        }

        return array_merge($legacyCounts, [
            'total' => $orders->count(),
            'items' => array_values($items),
        ]);
    }

    /**
     * Get user-facing display name when client name is empty.
     */
    public function getDisplayNameAttribute(): string
    {
        if (!empty($this->name) && $this->name !== '-' && $this->name !== 'N/A') {
            return $this->name;
        }

        return $this->company_name ?: ($this->phone ? 'Client (' . $this->phone . ')' : 'Client (' . $this->lead_code . ')');
    }
}
