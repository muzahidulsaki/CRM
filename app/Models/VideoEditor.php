<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoEditor extends Model
{
    use HasFactory;

    protected $table = 'video_editors';

    protected $fillable = [
        'name',
        'whatsapp',
        'mobile',
        'email',
        'editable_language',
        'response_rating',
        'quality_rating',
        'experience',
        'education',
        'usable_software',
        'computer_configuration',
        'ip_facility',
        'district',
        'upazila',
        'address',
        'rate',
        'clients_comment',
        'official_comment',
        'nid_number',
        'fathers_nid',
        'mothers_nid',
        'photo_path',
        'nid_path',
        'status',
        // নতুন ব্যাংক ও মোবাইল ব্যাংকিং ফিল্ডসমূহ
        'bank_name',
        'bank_branch',
        'account_holder',
        'account_number',
        'routing_number',
        'bkash_no',
        'nagad_no',
        'rocket_no',
    ];


    public function ledgers()
    {
        return $this->hasMany(VideoEditorLedger::class, 'video_editor_id');
    }

    public function payouts()
    {
        return $this->hasMany(VideoEditorPayout::class, 'video_editor_id');
    }
}
