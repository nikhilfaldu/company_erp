<?php

namespace Document\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentCategories extends Model
{
    protected $table = 'document_categories';

    protected $fillable = [
        'category_name',
    ];

    public function documents()
    {
        return $this->hasMany(Document::class, 'category_id');
    }
}
