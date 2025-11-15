<?php

namespace Holiday\Http\Controllers;

use Holiday\Http\Requests\CreateHolidayRequest;
use Holiday\Repositories\HolidayRepository;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HolidayController extends Controller
{

    protected $holidayRepository;
    public function __construct(HolidayRepository $holidayRepository)
    {
        $this->middleware('permission:read holiday', ['only' => ['index']]);
        $this->middleware('permission:create holiday', ['only' => ['create', 'store']]);
        $this->middleware('permission:update holiday', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete holiday', ['only' => ['destroy']]);
        $this->middleware('permission:export holiday data', ['only' => ['exportHolidays']]);
        $this->holidayRepository = $holidayRepository;
    }
    
    public function index(Request $request)
    {
        $list = $this->holidayRepository->getAll($request);
        if (request()->ajax()) {
            return $this->holidayRepository->getDatatable($list);
        }
        return view('Holiday::index', compact('list'));
    }

    public function create()
    {
        return view('Holiday::create');
    }

    public function store(CreateHolidayRequest $request)
    {
       $this->holidayRepository->createHoliday($request);
       return response()->json(['success' => 'Holiday Created Successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->holidayRepository->getHolidayById($id);
        return view('Holiday::edit', compact('data'));
    }

    public function update(CreateHolidayRequest $request, $id)
    {
        $this->holidayRepository->updateHoliday($request, $id);
        return response()->json(['success' => 'Holiday Updated successfully!!']);
    }

    public function destroy($id)
    {
        $holiday = $this->holidayRepository->getHolidayById($id);
        $holiday->delete();
        return response()->json(['success' => 'Holiday deleted successfully!!']);
    }

    public function exportHolidays(Request $request) 
    {    
        $holidays = $this->holidayRepository->getAll($request)->get();
        return commonExport($holidays, 'Holiday::export', 'holiday');
    }
}
