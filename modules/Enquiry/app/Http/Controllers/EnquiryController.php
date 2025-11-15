<?php

namespace Enquiry\Http\Controllers;

use Illuminate\Routing\Controller;
use Enquiry\Http\Requests\CreateEnquiryRequest;
use Enquiry\Repositories\EnquiryRepository;
use Illuminate\Http\Request;
use Enquiry\Models\Enquiry;

class EnquiryController extends Controller
{
    protected $enquiryRepository;

    public function __construct(EnquiryRepository $enquiryRepository)
    {
        $this->middleware('permission:read enquiry', ['only' => ['index']]);
        $this->middleware('permission:create enquiry', ['only' => ['create', 'store']]);
        $this->middleware('permission:update enquiry', ['only' => ['edit', 'update', 'updateStatus']]);
        $this->middleware('permission:delete enquiry', ['only' => ['destroy']]);
        $this->middleware('permission:manage enquiry followups', ['only' => ['showFollowup', 'createFollowup', 'destroyFollowup', 'updateStatusFollowup']]);
        $this->middleware('permission:export enquiry data', ['only' => ['exportEnquiry']]);

        $this->enquiryRepository = $enquiryRepository;
    }

    public function index(Request $request)
    {
        $department = departmentForStudentPortal();
        $statuses = config('constants.STATUS', []);
        if (empty($statuses)) {
            Log::error('Status constants not found in config/constants.php');
            throw new \Exception('Status constants configuration is missing.');
        }

        $statusCounts = $this->enquiryRepository->getStatusCounts();

        if (request()->ajax()) {
            $list = $this->enquiryRepository->getAll($request);
            return $this->enquiryRepository->getDatatable($list);
        }

        return view('Enquiry::index', compact('department', 'statusCounts'));
    }

    public function statusCounts(Request $request)
    {
        $statuses = config('constants.STATUS', []);
        if (empty($statuses)) {
            Log::error('Status constants not found in config/constants.php');
            return response()->json(['error' => 'Status constants configuration is missing.'], 500);
        }

        $statusCounts = $this->enquiryRepository->getStatusCounts();
        return response()->json(['statusCounts' => $statusCounts]);
    }

    public function create()
    {
        $department = departmentForStudentPortal();
        return view('Enquiry::create', compact('department'));
    }

    public function store(CreateEnquiryRequest $request)
    {
        $this->enquiryRepository->storeEnquiry($request->all());
        return response()->json(['success' => 'Enquiry Added Successfully!!']);
    }

    public function edit($id)
    {
        $department = departmentForStudentPortal();
        $data = $this->enquiryRepository->findByid($id);
        return view('Enquiry::edit', compact('data', 'department'));
    }

    public function update(CreateEnquiryRequest $request, $id)
    {
        $this->enquiryRepository->updateEnquiry($request->all(), $id);
        return response()->json(['success' => 'Enquiry Updated Successfully!!']);
    }

    public function destroy($id)
    {
        $enq = $this->enquiryRepository->findByid($id);
        $enq->delete();
        return response()->json(['success' => 'Enquiry Deleted Successfully!!']);
    }

    public function updateStatus(Request $request, $id)
    {
        $this->enquiryRepository->updateStatus($request->all(), $id);
        return response()->json(['success' => 'Status Updated Successfully!!']);
    }

    public function showFollowup($id, Request $request)
    {
        $enquiry = $this->enquiryRepository->findByid($id);
        if (request()->ajax()) {
            $list = $this->enquiryRepository->showFollowup($id, $request);
            return $this->enquiryRepository->getFollowUpDatatable($list);
        }
        return view('Enquiry::followup', compact('enquiry'));
    }

    public function createFollowup(Request $request, $id)
    {
        $this->enquiryRepository->createFollowup($request->all(), $id);
        return response()->json(['success' => 'Follow Up Created Successfully!!']);
    }

    public function destroyFollowup($id)
    {
        $followup = $this->enquiryRepository->followupfindByid($id);
        $followup->delete();
        return response()->json(['success' => 'Follow up Deleted Successfully!!']);
    }

    public function updateStatusFollowup(Request $request, $id)
    {
        $this->enquiryRepository->updateStatusFollowup($request->all(), $id);
        return response()->json(['success' => 'Status Updated Successfully!!']);
    }

    public function show($id)
    {
        return $this->enquiryRepository->findByid($id);
    }

    public function exportEnquiry(Request $request) 
    {    
        $enquiry = $this->enquiryRepository->getAll($request)->get();
        return commonExport($enquiry, 'Enquiry::export', 'enquiry');
    }
}