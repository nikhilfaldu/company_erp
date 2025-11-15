<?php

namespace Years\Http\Controllers;

use Illuminate\Routing\Controller;
use Years\Http\Requests\CreateYearsRequest;
use Illuminate\Http\Request;
use Years\Repositories\YearsRepository;

class YearsController extends Controller
{
    protected $yearsRepository;
    public function __construct(
        YearsRepository $yearsRepository
    )
    {
        $this->middleware('permission:read year', ['only' => ['index']]);
        $this->middleware('permission:create year', ['only' => ['create', 'store']]);
        $this->middleware('permission:update year', ['only' => ['edit', 'update', 'activeYear']]);
        $this->middleware('permission:delete year', ['only' => ['destroy']]);
        $this->yearsRepository = $yearsRepository;
    }

    public function index()
    {
        if (request()->ajax()) {
            $list = $this->yearsRepository->getAll();
            return $this->yearsRepository->getDatatable($list);
        }
        return view('Years::index');
    }

    public function create()
    {
        return view('Years::create');
    }

    public function store(CreateYearsRequest $request)
    {
        $this->yearsRepository->storeYears($request->all());
        return response()->json(['success' => 'Years Added Successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->yearsRepository->findByid($id);
        return view('Years::edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $this->yearsRepository->updateYears($request->all(), $id);
        return response()->json(['success' => 'Years Updated Successfully!!']);
    }

    public function destroy($id)
    {
        $waypoint = $this->yearsRepository->findByid($id);
        $waypoint->delete();
        return response()->json(['success' => 'Years Deleted Successfully!!']);
    }

    public function activeYear($id)
    {
        $this->yearsRepository->activeYear($id);
        return response()->json(['success' => 'Years Status Changes Successfully!!']);
    }
}