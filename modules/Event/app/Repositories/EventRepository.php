<?php

namespace Event\Repositories;

use Event\Models\Event;
use Event\Interfaces\EventInterface;
use Illuminate\Support\Facades\Auth;

class EventRepository implements EventInterface
{
    protected $event;
    function __construct(Event $event)
    {
        $this->event = $event;
    }

    public function getAll($request)
    {
        $event = $this->event::where("year_id", getActiveYearId());
        
        searchColumn($request->input('columns'), $event);
        orderColumn($request, $event, 'school_events.id');

        return $event;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
        ->addColumn('event_name', function ($data) {
            return $data->event_name;
        })
        ->addColumn('date', function ($data) {
            return $data->date;
        })
        ->addColumn('action', function ($data) {
            $button = "";
            if (Auth::user()->can('update event')) {
                $button .= '<button data-toggle="modal" data-target="#newEventEntry" type="button" class="editEventEntry btn" title="Edit" data-editeventid="' . $data->id . '"><i class="fa fa-edit"></i></button>';
            }
            if (Auth::user()->can('delete event')) {
                $button .= '<button type="button" class="deleteEventEntry btn" title="Delete" data-deleteeventid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
            }
            return $button;
        })->rawColumns(['action'])
        ->make(true);
    }

    public function createEvents($data)
    {
        $this->event::create([
            'event_name' => $data->event_name,
            'date' => $data->date,
            'year_id' => getActiveYearId()
        ]);
    }

    public function getEventById($id)
    {
        return $this->event::Find($id);
    }

    public function updateEvent($data , $id)
    {
        $event = $this->getEventById($id);
        $event->event_name = $data->event_name;
        $event->date = $data->date;
        $event->save();
    }
}
