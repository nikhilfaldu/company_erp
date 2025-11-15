<?php

namespace ERPSchools\Http\Controllers;

use App\Http\Controllers\Controller;
use ERPSchools\Http\Requests\CreateInvoiceRequest;
use ERPSchools\Models\ERPSchools;
use ERPSchools\Repositories\InvoiceRepository;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    protected $invoiceRepository;

    public function __construct(InvoiceRepository $invoiceRepository)
    {
        $this->middleware('permission:read event', ['only' => ['index']]);
        $this->middleware('permission:create event', ['only' => ['create', 'store']]);
        $this->middleware('permission:update event', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete event', ['only' => ['destroy']]);
        $this->middleware('permission:export event data', ['only' => ['exportSchoolERPSchools']]);
        $this->invoiceRepository = $invoiceRepository;
    }

    public function index(Request $request, $school_id)
    {
        if (request()->ajax()) {
            $list = $this->invoiceRepository->getAll($request, $school_id);
            return $this->invoiceRepository->getDatatable($list);
        }
        return view('ERPSchools::Invoice.index', compact('school_id'));
    }

    public function create($school_id)
    {
        return view('ERPSchools::Invoice.create', compact('school_id'));
    }
    
    public function show($id)
    {
        $data = $this->invoiceRepository->getInvoiceById($id);
        return view('ERPSchools::show', compact('data'));        
    }

    public function store(CreateInvoiceRequest $request)
    {
        $this->invoiceRepository->createInvoice($request);
        return response()->json(['success' => 'Invoice Created Successfully!!']);
    }

    public function edit($id, $school_id = null)
    {
        $invoice = $this->invoiceRepository->getInvoiceById($id);
        if (!$invoice) {
            return response()->json(['error' => 'Invoice not found.'], 404);
        }
        return view('ERPSchools::Invoice.edit', compact('invoice', 'school_id'));
    }

    public function update(CreateInvoiceRequest $request, $id)
    {
        $invoice = $this->invoiceRepository->updateInvoice($id, $request);
        if (!$invoice) {
            return response()->json(['error' => 'Invoice not found.'], 404);
        }
        return response()->json(['success' => 'Invoice updated successfully!!']);
    }

    public function destroy($id)
    {
        $invoice = $this->invoiceRepository->getInvoiceById($id);
        $invoice->delete();
        return response()->json(['success' => 'Invoice deleted successfully!!']);
    }
}