<?php

namespace Event\Http\Controllers;

use App\Http\Controllers\Controller;
use Event\Repositories\EventRepository;
use Event\Http\Requests\CreateEventRequest;
use Illuminate\Http\Request;

class EventController extends Controller
{
    protected $schoolEventRepository;
    public function __construct(EventRepository $schoolEventRepository)
    {
        $this->middleware('permission:read event', ['only' => ['index']]);
        $this->middleware('permission:create event', ['only' => ['create', 'store']]);
        $this->middleware('permission:update event', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete event', ['only' => ['destroy']]);
        $this->middleware('permission:export event data', ['only' => ['exportSchoolEvent']]);
        $this->schoolEventRepository = $schoolEventRepository;
    }

    public function index(Request $request)
    {
        if (request()->ajax()) {
            $list = $this->schoolEventRepository->getAll($request);
            return $this->schoolEventRepository->getDatatable($list);
        }

        return view('Event::index');
    }

    public function create()
    {
        return view('Event::create');
    }

    public function store(CreateEventRequest $request)
    {
       $this->schoolEventRepository->createEvents($request);
       return response()->json(['success' => 'Event Created Successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->schoolEventRepository->getEventById($id);
        return view('Event::edit', compact('data'));
    }

    public function update(CreateEventRequest $request, $id)
    {
        $this->schoolEventRepository->updateEvent($request, $id);
        return response()->json(['success' => 'Event Updated successfully!!']);
    }

    public function destroy($id)
    {
        $event = $this->schoolEventRepository->getEventById($id);
        $event->delete();
        return response()->json(['success' => 'Event deleted successfully!!']);
    }

    public function exportEvent(Request $request) 
    {    
        $events = $this->schoolEventRepository->getAll($request)->get();
        return commonExport($events, 'Event::export', 'Events');
    }
}
