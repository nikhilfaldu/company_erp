<?php

namespace CompanyInvoice\Http\Controllers;

use App\Http\Controllers\Controller;
use CompanyInvoice\Http\Requests\CreateInvoiceRequest;
use CompanyInvoice\Models\CompanyInvoiceAmountDetails;
use CompanyInvoice\Repositories\CompanyInvoiceRepository;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class CompanyInvoiceController extends Controller
{
    protected $companyInvoiceRepository;

    public function __construct(CompanyInvoiceRepository $companyInvoiceRepository)
    {
        $this->middleware('permission:read company invoice', ['only' => ['index']]);
        $this->middleware('permission:create company invoice', ['only' => ['create', 'store']]);
        $this->middleware('permission:update company invoice', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete company invoice', ['only' => ['destroy']]);
        $this->middleware('permission:read company invoice slip', ['only' => ['companyInvoiceSilp']]);
        $this->middleware('permission:export company invoice data', ['only' => ['exportSchoolERPSchools']]);
        $this->companyInvoiceRepository = $companyInvoiceRepository;
    }

    public function index(Request $request)
    {
        if (request()->ajax()) {
            $list = $this->companyInvoiceRepository->getAll($request);
            return $this->companyInvoiceRepository->getDatatable($list);
        }
        return view('CompanyInvoice::index');
    }

    public function create()
    {
        $hsnOptions = [];

        $jsonPath = base_path('modules/CompanyInvoice/resources/views/hsn_sac_codes.json');

        if (File::exists($jsonPath)) {
            $hsnOptions = json_decode(File::get($jsonPath), true);
        }

        return view('CompanyInvoice::create', compact('hsnOptions'));
    }


    public function store(CreateInvoiceRequest $request)
    {
        $companyInvoice = $this->companyInvoiceRepository->createInvoice($request);
        $this->companyInvoiceRepository->storeInvoiceAmountDetails($request->all(), $companyInvoice->id);
        return response()->json(['success' => 'Company Invoice Created Successfully!!']);
    }

    public function storeInvoiceAmountDetails(Request $request, $id)
    {
        $this->companyInvoiceRepository->storeInvoiceAmountDetails($request->all(), $id);
        return back()->with('success', 'Invoice item details added successfully!');
    }

    public function deleteInvoiceAmountDetail($id)
    {
        $result = $this->companyInvoiceRepository->deleteInvoiceAmountDetail($id);
        return response()->json($result);
    }

    public function edit($id)
    {
        $invoice = $this->companyInvoiceRepository->getInvoiceById($id);

        $invoiceDetails = $invoice->invoiceDetails ?? [];

        $hsnOptions = [];
        $jsonPath = base_path('modules/CompanyInvoice/resources/views/hsn_sac_codes.json');

        if (File::exists($jsonPath)) {
            $hsnOptions = json_decode(File::get($jsonPath), true);
        }

        return view('CompanyInvoice::edit', compact('invoice', 'invoiceDetails', 'hsnOptions'));
    }


    public function update(CreateInvoiceRequest $request, $id)
    {
        $invoice = $this->companyInvoiceRepository->updateInvoice($id, $request);
        if (!$invoice) {
            return response()->json(['error' => 'Invoice not found.'], 404);
        }
        return response()->json(['success' => 'Company Invoice updated successfully!!']);
    }

    public function destroy($id)
    {
        $invoice = $this->companyInvoiceRepository->getInvoiceById($id);
        $invoice->delete();
        return response()->json(['success' => 'Company Invoice deleted successfully!!']);
    }

    public function companyInvoiceSlip($id)
    {
        $data = $this->companyInvoiceRepository->getInvoiceById($id);
        $invoiceAmountDetails = CompanyInvoiceAmountDetails::where('company_invoice_id', $id)->orderBy('created_at', 'desc')->get();
        return view('CompanyInvoice::companyInvoiceSlip', compact('data', 'invoiceAmountDetails'));
    }

    public function exportcompanyInvoice(Request $request)
    {
        $companyInvoice = $this->companyInvoiceRepository->getAll($request)->get();
        return commonExport($companyInvoice, 'CompanyInvoice::export', 'Company Invoice');
    }
}
