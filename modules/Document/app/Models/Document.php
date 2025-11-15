<?php

namespace Document\Models;

use Admission\Models\StudentDetails;
use Illuminate\Database\Eloquent\Model;
use Users\Models\User;

class Document extends Model
{
    protected $table = 'user_documents_details';

    protected $fillable = [
        'user_id',
        'user_inactive_detail_id',
        'document_name',
        'upload_file',
        'category_id',
        'other_category',
        'description',
        'created_by',
    ];

    public function category()
    {
        return $this->belongsTo(DocumentCategories::class, 'category_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
