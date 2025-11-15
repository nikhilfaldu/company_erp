<?php

namespace Holiday\Repositories;

use Holiday\Models\Holiday;
use Holiday\Interfaces\HolidayInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class HolidayRepository implements HolidayInterface
{
    protected $holiday;
    function __construct(Holiday $holiday)
    {
        $this->holiday = $holiday;
    }

    public function getAll($request)
    {
        $holiday = $this->holiday::where('year_id', getActiveYearId());
    
        searchColumn($request->input('columns'), $holiday);
        orderColumn($request, $holiday, 'holidays.id');

        return $holiday;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
        ->addColumn('holiday_name', function ($data) {
            $name = $data->holiday_name;
            return $name;
        })
        ->addColumn('date', function ($data) {
            $date = $data->date;
            return $date;
        })
        ->addColumn('action', function ($data) {
            $button = "";
            if (Auth::user()->can('update holiday')) {
                $button .= '<button data-toggle="modal" data-target="#newHolidayEntry" type="button" class="editHolidayEntry btn" title="Edit" data-editholidayid="' . $data->id . '"><i class="fa fa-edit"></i></button>';
            }
            if (Auth::user()->can('delete holiday')) {
                $button .= '<button type="button" class="deleteHolidayEntry btn" title="Delete" data-deleteholidayid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
            }
            return $button;
        })->rawColumns(['action'])
        ->make(true);
    }

    public function createHoliday($data)
    {
        $this->holiday::create([
            'holiday_name' => $data->holiday_name,
            'date' => $data->date,
            'year_id' => getActiveYearId(),
        ]);
    }

    public function getHolidayById($id)
    {
        return $this->holiday::Find($id);
    }

    public function getHolidayInArray()
    {
        $holidays = $this->holiday::get();
        $disableholiday = [];
        foreach($holidays as $holiday) {
            $disableholiday[] = Carbon::parse($holiday->date)->format('d-m-Y');
        }

        return $disableholiday;
    }

    public function updateHoliday($data, $id)
    {
        $event = $this->getHolidayById($id);
        $event->holiday_name = $data->holiday_name;
        $event->date = $data->date;
        $event->save();
    }
}
