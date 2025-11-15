<?php

namespace Users\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserInactiveDetails extends Model
{
    // use SoftDeletes;

    public $table = 'user_inactive_details';

    protected $fillable = [
        'user_id',
        'last_working_day',
        'notice_period_served',
        'notice_period_days',
        'resignation_reason',
        'other_reason_text',
        'category_id',
        'other_category',
        'termination_reason',
        'handover_completed',
    ];
    
    public function inactiveDocuments()
    {
        return $this->hasMany(UserInactiveDocumentsDetails::class, 'user_inactive_detail_id', 'id');
    }
}
