<?php

namespace ERPSchools\Repositories;

use ERPSchools\Interfaces\InvoiceInterface;
use ERPSchools\Models\ERPSchools;
use ERPSchools\Models\ERPSchoolsContact;
use ERPSchools\Models\ERPSchoolsInvoice;
use Illuminate\Support\Facades\Auth;

class InvoiceRepository implements InvoiceInterface
{
    protected $eRPSchools;
    protected $eRPSchoolsContact;
    protected $eRPSchoolsInvoice;

    public function __construct(ERPSchools $eRPSchools, ERPSchoolsContact $eRPSchoolsContact, ERPSchoolsInvoice $eRPSchoolsInvoice)
    {
        $this->eRPSchools = $eRPSchools;
        $this->eRPSchoolsContact = $eRPSchoolsContact;
        $this->eRPSchoolsInvoice = $eRPSchoolsInvoice;
    }

    public function getAll($request, $school_id = null)
    {
        $eRPSchoolsInvoice = $this->eRPSchoolsInvoice::query();
        
        if ($school_id) {
            $eRPSchoolsInvoice->where('school_id', $school_id);
        }
        
        searchColumn($request->input('columns'), $eRPSchoolsInvoice);
        orderColumn($request, $eRPSchoolsInvoice, 'schools_erp_invoice_details.id');

        return $eRPSchoolsInvoice;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('invoice_date', function ($data) {
                return $data->invoice_date;
            })
            ->addColumn('state', function ($data) {
                return $data->state;
            })
            ->addColumn('gst_no', function ($data) {
                return $data->gst_no;
            })
            ->addColumn('pan_no', function ($data) {
                return $data->pan_no;
            })
            ->addColumn('student_qty', function ($data) {
                return $data->student_qty;
            })
            ->addColumn('rate', function ($data) {
                return $data->rate;
            })
            ->addColumn('discount', function ($data) {
                return $data->discount;
            })
            ->addColumn('action', function ($data) {
                $button = "";
                if (Auth::user()->can('update erpschools')) {
                    $button .= '<button data-toggle="modal" data-target="#newInvoiceEntry" data-invoice-id="' . $data->id . '" type="button" class="editInvoiceEntry btn" title="Edit"><i class="fa fa-edit"></i></button>';           
                }
                if (Auth::user()->can('delete erpschools')) {
                    $button .= '<button type="button" class="deleteERPSchoolsEntry btn" title="Delete" data-deleteeRPSchoolsid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                }
                // if (Auth::user()->can('view erpschools')) { 
                    $button .= '<a class="btn" title="View" href="' . route("erpSchools.schoolInvoice", $data->id) . '"><i class="fa fa-eye"></i></a>';
                // }       
                return $button;
            })->rawColumns(['action'])
            ->make(true);
        }
    
    public function createInvoice($data)
    { 
        $this->eRPSchoolsInvoice::create([
            'school_id' => $data->school_id,
            'invoice_date' => $data->invoice_date,
            'state' => $data->state,
            'gst_no' => $data->gst_no,
            'pan_no' => $data->pan_no,
            'student_qty' => $data->student_qty,
            'rate' => $data->rate,
            'discount' => $data->discount,
        ]);
    }

    public function getInvoiceById($id)
    {
        return $this->eRPSchoolsInvoice::with('school')->Find($id);
    }
    
    public function updateInvoice($id, $data)
    {
        $invoice = $this->eRPSchoolsInvoice::find($id);
        if ($invoice) {
            $invoice->update([
                'school_id' => $data->school_id,
                'invoice_date' => $data->invoice_date,
                'state' => $data->state,
                'gst_no' => $data->gst_no,
                'pan_no' => $data->pan_no,
                'student_qty' => $data->student_qty,
                'rate' => $data->rate,
                'discount' => $data->discount,
            ]);
        }
        return $invoice;
    }
}