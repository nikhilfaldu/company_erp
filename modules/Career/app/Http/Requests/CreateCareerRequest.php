<?php

namespace Career\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCareerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'first_name' => 'required|string|max:200',
            'middle_name' => 'required|string|max:200',
            'last_name' => 'required|string|max:200',
            'contact_number' => 'required|numeric|digits_between:7,13',
            'email' => 'required|email|max:200',
            'date' => 'required|date',
            'title' => 'required|string|max:200|exists:career_jobs,job_title',
            'message' => 'nullable|string|max:1000',
            'address' => 'required|string|max:500',
            'date_of_birth' => 'required|date|before:today',
            'marital_status' => 'required|in:Single,Married',
            'college_name' => 'required|string|max:200',
            'qualification' => 'required|string|max:200',
            'specialization' => 'required|string|max:200',
            'hobbies' => 'required|string|max:500',
            'current_salary' => 'required|numeric|min:0',
            'expected_salary' => 'required|numeric|min:0',

            'work_experience' => 'array',
            'work_experience*' => 'required|string',
    
            'previous_company' => 'array',
            'previous_company*' => 'required|string',
    
            'designation' => 'array',
            'designation*' => 'required|string',
    
            'start_duration' => 'array',
            'start_duration*' => 'required|string',
    
            'end_duration' => 'array',
            'end_duration*' => 'required|string',
        ];

        if ($this->isMethod('post')) {
            $rules['upload_file'] = 'required|file|mimes:pdf|max:2048';
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['upload_file'] = 'nullable|file|mimes:pdf|max:2048';
        }

        return $rules;
    }
}