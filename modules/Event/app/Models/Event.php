<?php

namespace Event\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    public $table = 'school_events';
    protected $fillable = [
        'event_name',
        'date',
        'year_id',
    ];

    public function getDateAttribute($value)
    {
        return date('d-M-Y',strtotime($value));
    }
}
