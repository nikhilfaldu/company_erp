<?php

namespace ERPSchools\Http\Controllers;

use App\Http\Controllers\Controller;
use ERPSchools\Http\Requests\CreateERPSchoolsRenewalsRequest;
use ERPSchools\Repositories\ERPSchoolsRepository;
use ERPSchools\Http\Requests\CreateERPSchoolsRequest;
use ERPSchools\Models\ERPSchoolsDeployment;
use ERPSchools\Repositories\InvoiceRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ERPSchoolsController extends Controller
{
    protected $schoolERPSchoolsRepository;
    protected $schoolInvoiceRepository;
    public function __construct(ERPSchoolsRepository $schoolERPSchoolsRepository, InvoiceRepository $schoolInvoiceRepository)
    {
        $this->middleware('permission:read event', ['only' => ['index']]);
        $this->middleware('permission:create event', ['only' => ['create', 'store']]);
        $this->middleware('permission:update event', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete event', ['only' => ['destroy']]);
        $this->middleware('permission:export event data', ['only' => ['exportSchoolERPSchools']]);
        $this->schoolERPSchoolsRepository = $schoolERPSchoolsRepository;
        $this->schoolInvoiceRepository = $schoolInvoiceRepository;
    }

    public function index(Request $request)
    {
        if (request()->ajax()) {
            $list = $this->schoolERPSchoolsRepository->getAll($request);
            return $this->schoolERPSchoolsRepository->getDatatable($list);
        }

        return view('ERPSchools::index');
    }

    public function create()
    {
        return view('ERPSchools::create');
    }

    public function show($id)
    {
        $data = $this->schoolERPSchoolsRepository->getERPSchoolsById($id);
        return view('ERPSchools::show', compact('data'));        
    }

    public function store(CreateERPSchoolsRequest $request)
    {
        $this->schoolERPSchoolsRepository->createERPSchoolss($request);
        return response()->json(['success' => 'ERPSchools Created Successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->schoolERPSchoolsRepository->getERPSchoolsById($id);
        return view('ERPSchools::edit', compact('data'));
    }

    public function update(CreateERPSchoolsRequest $request, $id)
    {
        $this->schoolERPSchoolsRepository->updateERPSchools($request, $id);
        return response()->json(['success' => 'ERPSchools Updated successfully!!']);
    }

    public function destroy($id)
    {
        $event = $this->schoolERPSchoolsRepository->getERPSchoolsById($id);
        $event->delete();
        return response()->json(['success' => 'ERPSchools deleted successfully!!']);
    }

    public function exportERPSchools(Request $request)
    {
        $events = $this->schoolERPSchoolsRepository->getAll($request)->get();
        return commonExport($events, 'ERPSchools::export', 'ERPSchoolss');
    }

    public function updateContactDetails(Request $request, $id)
    {
        $this->schoolERPSchoolsRepository->getSchoolContactDetailsBySchoolId($request->all(), $id);
        return back()->with('success', 'Contact details updated successfully!');
    }

    public function updateSchoolDetails(Request $request, $id)
    {
        $user = $this->schoolERPSchoolsRepository->getERPSchoolsById($id);

        $updateData = $request->only(['school_name', 'address']);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $fileName = $file->getClientOriginalName();
            $file->storeAs('public/schools/logo', $fileName);
            $updateData['logo'] = 'storage/schools/logo/' . $fileName;
        }

        $user->update($updateData);

        return back()->with('success', 'School details updated successfully!');
    }

    public function getSchoolDeploymentDetails($id)
    {
        $deployment = ERPSchoolsDeployment::where('school_id', $id)->first();

        if ($deployment) {
            return response()->json([
                'message' => 'School deployment already exists!',
                'deployment' => $deployment,
                'status' => 403,
            ], 200);
        }

        $newDeployment = ERPSchoolsDeployment::create([
            'school_id' => $id,
            'created_by' => auth()->id() ?? 1,
        ]);

        return response()->json([
            'message' => 'School deployment created successfully!',
            'deployment' => $newDeployment,
            'status' => 201,
        ], 201);
    }

    public function storeRenewalsDate(CreateERPSchoolsRenewalsRequest $request, $id)
    {
        $this->schoolERPSchoolsRepository->storeRenewals($request->all(), $id);
        // return back()->with('success', 'Renewals date added successfully!!');
        return response()->json(['success' => 'Renewals date added successfully!!']);

    }

    public function updateRenewals(CreateERPSchoolsRenewalsRequest $request, $id)
    {
        $this->schoolERPSchoolsRepository->updateRenewals($request->all(), $id);
        // return back()->with('success', 'Renewals updated successfully!!');
        return response()->json(['success' => 'Renewals updated successfully!!']);
    }

    public function deleteRenewalsDate($id)
    {
        $this->schoolERPSchoolsRepository->getRenewalsById($id)->delete();
        // return back()->with('success', 'Renewals deleted successfully!!');
        return response()->json(['success' => 'Renewals deleted successfully!!']);
    }

    public function schoolInvoice($id)
    {
        $data = $this->schoolInvoiceRepository->getInvoiceById($id);
        return view('ERPSchools::partials.invoice', compact('data'));   
    }
}
