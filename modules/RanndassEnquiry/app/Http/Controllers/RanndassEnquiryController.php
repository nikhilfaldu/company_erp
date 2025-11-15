<?php

namespace RanndassEnquiry\Http\Controllers;

use App\Http\Controllers\Controller;
use RanndassEnquiry\Repositories\RanndassEnquiryRepository;
use RanndassEnquiry\Http\Requests\CreateRanndassEnquiryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RanndassEnquiryController extends Controller
{
    protected $schoolRanndassEnquiryRepository;

    public function __construct(RanndassEnquiryRepository $schoolRanndassEnquiryRepository)
    {
        $this->middleware('permission:read ranndassEnquiry', ['only' => ['index']]);
        $this->middleware('permission:create ranndassEnquiry', ['only' => ['create', 'store']]);
        $this->middleware('permission:update ranndassEnquiry', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete ranndassEnquiry', ['only' => ['destroy']]);
        $this->middleware('permission:export ranndassEnquiry data', ['only' => ['exportRanndassEnquiry']]);
        $this->middleware('permission:send ranndassEnquiry email', ['only' => ['sendEmail']]); // Added email permission middleware
        $this->schoolRanndassEnquiryRepository = $schoolRanndassEnquiryRepository;
    }

    public function index(Request $request)
    {
        if (request()->ajax()) {
            $list = $this->schoolRanndassEnquiryRepository->getAll($request);
            return $this->schoolRanndassEnquiryRepository->getDatatable($list);
        }

        return view('RanndassEnquiry::index');
    }

    public function create()
    {
        return view('RanndassEnquiry::create');
    }

    public function show($id)
    {
        $data = $this->schoolRanndassEnquiryRepository->getRanndassEnquiryById($id);
        return view('RanndassEnquiry::show', compact('data'));
    }

    public function store(CreateRanndassEnquiryRequest $request)
    {
        $this->schoolRanndassEnquiryRepository->createRanndassEnquirys($request);
        return response()->json(['success' => 'RanndassEnquiry Created Successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->schoolRanndassEnquiryRepository->getRanndassEnquiryById($id);
        return view('RanndassEnquiry::edit', compact('data'));
    }

    public function update(CreateRanndassEnquiryRequest $request, $id)
    {
        $this->schoolRanndassEnquiryRepository->updateRanndassEnquiry($request, $id);
        return response()->json(['success' => 'Ranndass Enquiry Updated successfully!!']);
    }

    public function exportRanndassEnquiry(Request $request)
    {
        $events = $this->schoolRanndassEnquiryRepository->getAll($request)->get();
        return commonExport($events, 'RanndassEnquiry::export', 'RanndassEnquirys');
    }

    public function storeAPI(CreateRanndassEnquiryRequest $request)
    {
        $this->schoolRanndassEnquiryRepository->createRanndassEnquirys($request);
        return response()->json(['success' => 'Message submitted successfully!'], 201);
    }

    public function destroy($id)
    {
        $event = $this->schoolRanndassEnquiryRepository->getRanndassEnquiryById($id);
        $event->delete();
        return response()->json(['success' => 'RannDass Enquiry deleted successfully!!']);
    }

    public function sendEmail(Request $request, $id)
    {
        $enquiry = $this->schoolRanndassEnquiryRepository->getRanndassEnquiryById($id);

        if ($enquiry->email_sent) {
            return response()->json(['success' => 'Email already sent!']);
        }

        if (empty($enquiry->email) || !filter_var($enquiry->email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['error' => 'Invalid email address: ' . $enquiry->email], 400);
        }

        try {
            $to_name = $enquiry->first_name . ' ' . $enquiry->last_name;
            $to_email = $enquiry->email;
            $data = ['enquiry' => $enquiry];

            Mail::send('RanndassEnquiry::email_template', $data, function ($message) use ($to_name, $to_email) {
                $message->to($to_email, $to_name)
                    ->subject('Ranndass Enquiry Follow-Up');
            });

            $this->schoolRanndassEnquiryRepository->markEmailSent($id);
            return response()->json(['success' => 'Email sent successfully!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to send email: ' . $e->getMessage()], 500);
        }
    }
}
