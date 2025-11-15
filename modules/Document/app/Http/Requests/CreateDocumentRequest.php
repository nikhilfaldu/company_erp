<?php

namespace Document\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    // CreateDocumentRequest.php
    public function rules()
    {
        return [
            'document_name'   => 'required|string|max:200',
            'upload_file'     => 'required|file|mimes:pdf,jpg,jpeg,png,txt|max:4096',
            'category_id'     => 'required|integer|exists:document_categories,id',
            'other_category'  => 'nullable|nullable|string|max:255',
            'description'     => 'nullable|string|max:1000',
            'user_id'         => 'required|exists:users,id',
        ];
    }
}
