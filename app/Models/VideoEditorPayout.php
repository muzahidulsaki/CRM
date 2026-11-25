<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoEditorPayout extends Model
{
    use HasFactory;

    protected $fillable = [
        'payout_code',
        'video_editor_id',
        'amount',
        'payment_date',
        'payment_method',
        'transaction_id',
        'notes',
        'created_by',
    ];

    public function videoEditor()
    {
        return $this->belongsTo(VideoEditor::class, 'video_editor_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
