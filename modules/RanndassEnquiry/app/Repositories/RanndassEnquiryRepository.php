<?php

namespace RanndassEnquiry\Repositories;

use RanndassEnquiry\Models\RanndassEnquiry;
use RanndassEnquiry\Interfaces\RanndassEnquiryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RanndassEnquiryRepository implements RanndassEnquiryInterface
{
    protected $ranndassEnquiry;

    function __construct(RanndassEnquiry $ranndassEnquiry)
    {
        $this->ranndassEnquiry = $ranndassEnquiry;
    }

    public function getAll($request)
    {
        $ranndassEnquiry = $this->ranndassEnquiry::query()
            ->select(
                'ranndass_enquiries.*',
                DB::raw('CONCAT(first_name, " ", COALESCE(last_name, "")) as name')
            );

        searchColumn($request->input('columns'), $ranndassEnquiry);
        orderColumn($request, $ranndassEnquiry, 'ranndass_enquiries.id');

        return $ranndassEnquiry;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('name', function ($data) {
                return $data->name; 
            })
            ->addColumn('email', function ($data) {
                return $data->email;
            })
            ->addColumn('phone', function ($data) {
                return $data->phone;
            })
            ->addColumn('school_name', function ($data) {
                return $data->school_name;
            })
            ->addColumn('students_strength', function ($data) {
                return $data->students_strength;
            })
            ->addColumn('city', function ($data) {
                return $data->city;
            })
            ->addColumn('about', function ($data) {
                return $data->about;
            })
            ->addColumn('action', function ($data) {
                $button = "";
                if (Auth::user()->can('send ranndassEnquiry email')) {
                    $button .= '<button type="button" class="sendEmail btn" title="Send Email" data-ranndassEnquiryId="' . $data->id . '" data-email="' . $data->email . '">';
                    $button .= $data->email_sent 
                        ? '<i class="fa fa-envelope-open" style="color: green;"></i>' 
                        : '<i class="fa fa-envelope" style="color: black;"></i>';
                    $button .= '</button> ';
                }
                
                if (Auth::user()->can('update ranndassEnquiry')) {
                    $button .= '<button type="button" class="editRanndassEnquiryEntry btn" title="Edit" data-editranndassEnquiryid="' . $data->id . '"><i class="fa fa-edit"></i></button> ';
                }
                if (Auth::user()->can('delete ranndassEnquiry')) {
                    $button .= '<button type="button" class="deleteRanndassEnquiryEntry btn" title="Delete" data-deleteranndassEnquiryid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                }
                return $button;
            })->rawColumns(['action'])
            ->make(true);
    }

    public function createRanndassEnquirys($data)
    {
        $input = $data->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'school_name',
            'students_strength',
            'city',
            'about'
        ]);

        return $this->ranndassEnquiry::create([
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name'],
            'email' => $input['email'],
            'phone' => $input['phone'],
            'school_name' => $input['school_name'],
            'students_strength' => $input['students_strength'],
            'city' => $input['city'],
            'about' => $input['about'],
        ]);
    }

    public function updateRanndassEnquiry($data, $id)
    {
        $input = $data->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'school_name',
            'students_strength',
            'city',
            'about'
        ]);

        $enquiry = $this->ranndassEnquiry::findOrFail($id);
        $enquiry->update([
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name'],
            'email' => $input['email'],
            'phone' => $input['phone'],
            'school_name' => $input['school_name'],
            'students_strength' => $input['students_strength'],
            'city' => $input['city'],
            'about' => $input['about'],
        ]);
        return $enquiry;
    }

    public function getRanndassEnquiryById($id)
    {
        return $this->ranndassEnquiry::findOrFail($id);
    }

    public function markEmailSent($id)
    {
        $enquiry = $this->ranndassEnquiry::findOrFail($id);
        $enquiry->update(['email_sent' => true]);
        return $enquiry;
    }
}