<?php

namespace Users\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserInactiveDocumentsDetails extends Model
{
    // use SoftDeletes;

    public $table = 'user_documents_details';

    protected $fillable = [
        'user_id',
        'user_inactive_detail_id',
        'upload_file',
        'document_name',
        'description',
        'category_id',
        'other_category',
        'created_by'    
    ];
}
