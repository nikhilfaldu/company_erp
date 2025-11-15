<?php

namespace Years\Repositories;

use Illuminate\Support\Facades\Auth;
use Years\Models\Years;
use Years\Interfaces\YearsInterface;

class YearsRepository implements YearsInterface
{
    protected $years;
    public function __construct(Years $years)
    {
        $this->years = $years;
    }

    public function getAll()
    {
        return $this->years::orderBy('id', 'desc')->get();
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('Year Name', function ($data) {
                return  $data->year_name;
            })
            ->addColumn('Start Date', function ($data) {
                return $data->start_date;
            })
            ->addColumn('End Date', function ($data) {
                return $data->end_date;
            })
            ->addColumn('Status', function ($data) {
                $status = $data->status;
                if ($status == "ACTIVE") {
                    return '<button data-editYearsid=' . $data->id . ' class="btn changeStatus"><span class="badge bg-success">' . $status . '</span></button>';
                } else {
                    return '<button data-editYearsid=' . $data->id . ' class="btn changeStatus"><span class="badge bg-danger">' . $status . '</span></button>';
                }
            })
            ->addColumn('action', function ($data) {
                $button = '';
                if (Auth::user()->can('update year')) {
                    $button .= '<button data-toggle="modal"
                    data-target="#newYearsEntry" data-editYearsid=' . $data->id . ' class="btn editYearsEntry">
                    <i class="fas fa-edit"></i></button>';
                }
                // if (Auth::user()->can('delete year')) {
                //     $button .= '<button data-yearsID=' . $data->id . ' class="btn deleteYears">
                //     <i class="fas fa-trash"></i></button>';
                // }
                return $button;
            })->rawColumns(['action', 'Status'])
            ->make(true);
    }

    public function storeYears($data)
    {
        $data['status'] = config('constants.STATUS.INACTIVE');
        $this->years::create($data);
    }

    public function updateYears($data, $id)
    {
        $updatedata = $this->findByid($id);
        $updatedata->update($data);
    }

    public function findByid($id)
    {
        return $this->years::find($id);
    }

    public function activeYear($id)
    {
        $this->years::where('id', '<>', $id)->update(['status' => "INACTIVE"]);

        $item = $this->years::findOrFail($id);
        $item->update(['status' => "ACTIVE"]);
    }
}