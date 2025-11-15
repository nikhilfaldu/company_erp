<?php

namespace Users\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserInactiveDocumentRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'user_id'             => 'required',
            'user_inactive_detail_id' => 'nullable',
            'upload_file'         => 'required|file|mimes:pdf,jpg,jpeg,png,txt|max:4096',
            'document_name'       => 'required|string|max:255',
            'description'         => 'nullable|string|max:1000',
            'category_id'         => 'required',
            'other_category'      => 'nullable|string|max:255',
            'created_by'          => 'nullable',
        ];
    }
}
