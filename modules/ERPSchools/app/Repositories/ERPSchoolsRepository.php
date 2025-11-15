<?php

namespace ERPSchools\Repositories;

use ERPSchools\Models\ERPSchools;
use ERPSchools\Interfaces\ERPSchoolsInterface;
use ERPSchools\Models\ERPSchoolsContact;
use ERPSchools\Models\ERPSchoolsInvoice;
use ERPSchools\Models\ERPSchoolsRenewals;
use Illuminate\Support\Facades\Auth;

class ERPSchoolsRepository implements ERPSchoolsInterface
{
    protected $eRPSchools;
    protected $eRPSchoolsContact;
    protected $eRPSchoolsInvoice;
    protected $eRPSchoolsRenewals;

    function __construct(ERPSchools $eRPSchools, ERPSchoolsContact $eRPSchoolsContact, ERPSchoolsInvoice $eRPSchoolsInvoice, ERPSchoolsRenewals $eRPSchoolsRenewals)
    {
        $this->eRPSchools = $eRPSchools;
        $this->eRPSchoolsContact = $eRPSchoolsContact;
        $this->eRPSchoolsInvoice = $eRPSchoolsInvoice;
        $this->eRPSchoolsRenewals = $eRPSchoolsRenewals;
    }

    public function getAll($request)
    {
        $eRPSchools = $this->eRPSchools::query();
        
        searchColumn($request->input('columns'), $eRPSchools);
        orderColumn($request, $eRPSchools, 'schools_erp.id');

        return $eRPSchools;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
        ->addColumn('school_name', function ($data) {
            return $data->school_name;
        })
        ->addColumn('subdomain', function ($data) {
            return $data->subdomain . ".ranndass.com";
        })
        ->addColumn('address', function ($data) {
            return $data->address;
        })
        ->addColumn('created_at', function ($data) {
            return date_formatter($data->created_at);
        })
        ->addColumn('action', function ($data) {
            $button = "";
            if (Auth::user()->can('update erpschools')) {
                $button .= '<a class="btn" title="Edit" href="'. route("erp-schools.show", $data->id) .'"><i class="fa fa-cog"></i></a>';
            }
            if (Auth::user()->can('delete erpschools')) {
                $button .= '<button type="button" class="deleteERPSchoolsEntry btn" title="Delete" data-deleteeRPSchoolsid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
            }
            return $button;
        })->rawColumns(['action'])
        ->make(true);
    }

    public function createERPSchoolss($data)
    {
        $this->eRPSchools::create([
            'school_name' => $data->school_name,
            'subdomain' => $data->subdomain,
            'address' => $data->address,
            'db_name' => 'erp_' . $data->subdomain,
        ]);
    }

    public function getERPSchoolsById($id)
    {
        return  $this->eRPSchools::with('contact','invoice','deployment','renewals')->Find($id);
    }

    public function updateERPSchools($data, $id)
    {
        $eRPSchools = $this->getERPSchoolsById($id);
        $eRPSchools->school_name = $data->school_name;
        $eRPSchools->subdomain = $data->subdomain;
        $eRPSchools->address = $data->address;
        $eRPSchools->save();   
    }

    public function getSchoolContactDetailsBySchoolId($data, $schoolid)
    {
        $user = $this->eRPSchoolsContact::updateOrCreate(
            ['school_id' => $schoolid],
            $data
        );
    }

    // public function getSchoolInvoiceDetailsBySchoolId($data, $schoolid)
    // {

    //     $user = $this->eRPSchoolsInvoice::updateOrCreate(
    //         ['school_id' => $schoolid],
    //         $data
    //     );
    // }

    public function getRenewalsById($id)
    {
        return $this->eRPSchoolsRenewals->find($id);
    }

    public function storeRenewals($data , $id)
    {
        $data['school_id'] = $id;
        ERPSchoolsRenewals::create($data);
    }

    public function updateRenewals($data, $id)
    {
        $renewal = $this->getRenewalsById($id);
        if ($renewal) {
            $renewal->update($data);
        }
        return $renewal;
    }
}
