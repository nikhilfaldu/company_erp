<?php

namespace Career\Http\Controllers;

use Career\Http\Requests\CreateCareerFeeSetupRequest;
use Illuminate\Routing\Controller;
use Career\Http\Requests\CreateCareerRequest;
use Career\Repositories\CareerRepository;
use Illuminate\Http\Request;
use Career\Http\Requests\FeesPaymentRequest;
use Career\Models\Career;
use Career\Models\CareerExperienceDetail;
use Career\Models\CareerFollowup;
use Career\Models\CareerStatues;
use Job\Models\Job;
use App\Jobs\SendCareerApplicationCandidateEmail;
use App\Jobs\SendCareerApplicationOwnerEmail;
use Illuminate\Support\Facades\Log;

class CareerController extends Controller
{
    protected $CareerRepository;

    public function __construct(CareerRepository $CareerRepository)
    {
    $this->middleware('permission:read career', ['only' => ['index']]);
    $this->middleware('permission:read job', ['only' => ['index']]);
    $this->middleware('permission:create career', ['only' => ['create', 'store']]);
    $this->middleware('permission:update career', ['only' => ['edit', 'update', 'updateStatus']]);
    $this->middleware('permission:delete career', ['only' => ['destroy']]);
    $this->middleware('permission:manage career followups', ['only' => ['showFollowup', 'createFollowup', 'updateStatusFollowup']]);
    $this->middleware('permission:update career followups', ['only' => ['editFollowup', 'updateFollowup']]);
    $this->middleware('permission:delete career followups', ['only' => ['destroyFollowup']]);
    $this->middleware('permission:manage career fees', ['only' => ['storeFees', 'careerPayments', 'paymentReceipt']]);
    $this->middleware('permission:export career data', ['only' => ['exportCareer']]);
    $this->middleware('permission:read careerStatues', ['only' => ['index']]);
    $this->middleware('permission:read careerDetails', ['only' => ['index']]);

    $this->CareerRepository = $CareerRepository;
}


    public function index(Request $request)
    {
        $department = departmentForStudentPortal();
        $statuses = config('constants.STATUS', []);
        if (empty($statuses)) {
            throw new \Exception('Status constants configuration is missing.');
        }

        $statusCounts = $this->CareerRepository->getStatusCounts();

        if (request()->ajax()) {
            $list = $this->CareerRepository->getAll($request);
            return $this->CareerRepository->getDatatable($list);
        }

        return view('Career::index', compact('department', 'statusCounts'));
    }

    public function getStatusCounts(Request $request)
    {
        $statuses = config('constants.STATUS', []);
        if (empty($statuses)) {
            return response()->json(['error' => 'Status constants configuration is missing.'], 500);
        }

        $statusCounts = $this->CareerRepository->getStatusCounts();

        return response()->json(['statusCounts' => $statusCounts]);
    }

    public function create()
    {
        $department = departmentForStudentPortal();
        $job_titles = Job::pluck('job_title', 'job_title')->toArray();
        return view('Career::create', compact('department', 'job_titles'));
    }

    public function store(CreateCareerRequest $request)
    {
        $career = $this->CareerRepository->storeCareer($request);
        $this->CareerRepository->storeExperienceDetailsCareer($request->all(), $career->id);

        return response()->json(['success' => 'Career Added Successfully!!']);
    }

    public function edit($id)
    {
        $department = departmentForStudentPortal();
        $data = $this->CareerRepository->findByid($id);
        $job_titles = Job::pluck('job_title', 'job_title')->toArray();
        return view('Career::edit', compact('data', 'department', 'job_titles'));
    }

    public function update(CreateCareerRequest $request, $id)
    {
        $this->CareerRepository->updateCareer($request, $id);
        return response()->json(['success' => 'Career Updated Successfully!!']);
    }

    public function destroy($id)
    {
        $enq = $this->CareerRepository->findByid($id);
        $enq->delete();
        return response()->json(['success' => 'Career Deleted Successfully!!']);
    }

    public function updateStatus(Request $request, $id)
    {
        $this->CareerRepository->updateStatus($request->all(), $id);
        return response()->json(['success' => 'Status Updated Successfully!!']);
    }

    public function careerStatues($id)
    {
        $career = $this->CareerRepository->findById($id);
        $statusHistory = CareerStatues::with('user')->where('career_id', $id)->orderBy('created_at', 'desc')->get();
        return view('Career::careerStatus', compact('statusHistory', 'career'));
    }

    public function careerDetails($id)
    {
        $career = $this->CareerRepository->findByid($id);
        $statusHistory = CareerStatues::where('career_id', $id)->orderBy('created_at', 'desc')->get();
        $experienceDetails = CareerExperienceDetail::where('career_id', $id)->orderBy('created_at', 'desc')->get();
        $followups = CareerFollowup::where('career_id', $id)->orderBy('created_at', 'desc')->get();

        return view('Career::careerDetails', compact('career', 'statusHistory', 'experienceDetails', 'followups'));
    }

    public function storeExperienceDetails(Request $request, $id)
    {
        $this->CareerRepository->storeExperienceDetailsCareer($request->all(), $id);
        return back()->with('success', 'Experience details Add successfully!');
    }

    public function deleteExperienceDetail($id)
    {
        $result = $this->CareerRepository->deleteExperienceDetail($id);
        return response()->json($result);
    }

    public function showFollowup($id, Request $request)
    {
        $career = $this->CareerRepository->findByid($id);
        if (request()->ajax()) {
            $list = $this->CareerRepository->showFollowup($id, $request);
            return $this->CareerRepository->getFollowUpDatatable($list);
        }
        return view('Career::followup', compact('career'));
    }

    public function createFollowup(Request $request, $id)
    {
        $this->CareerRepository->createFollowup($request->all(), $id);
        return response()->json(['success' => 'Follow Up Created Successfully!!']);
    }

    public function destroyFollowup($id)
    {
        $followup = $this->CareerRepository->followupfindByid($id);
        $followup->delete();
        return response()->json(['success' => 'Follow up Deleted Successfully!!']);
    }

    public function updateStatusFollowup(Request $request, $id)
    {
        $this->CareerRepository->updateStatusFollowup($request->all(), $id);
        return response()->json(['success' => 'Status Updated Successfully!!']);
    }

    public function show($id)
    {
        return $this->CareerRepository->findByid($id);
    }

    public function exportCareer(Request $request)
    {
        $career = $this->CareerRepository->getAll($request)->get();
        return commonExport($career, 'Career::export', 'career');
    }

    public function getJobTitles()
    {
        $job_titles = Job::pluck('job_title')->toArray();
        return response()->json(['job_titles' => $job_titles]);
    }

    public function editFollowup($id)
    {
        $followup = $this->CareerRepository->getFollowupForEdit($id);
        return response()->json([
            'notes' => $followup->notes,
            'date' => $followup->date,
            'time' => $followup->time,
        ]);
    }

    public function updateFollowup(Request $request, $id)
    {
        $this->CareerRepository->updateFollowup($request->all(), $id);
        return response()->json(['success' => 'Follow Up Updated Successfully!!']);
    }

    public function storeAPI(CreateCareerRequest $request)
    {
        // Check for duplicate job application
        if ($this->CareerRepository->checkJobExist($request->input('email'), $request->input('title'))) {
            return response()->json(['error' => 'You have already applied for this job!'], 422);
        }

        try {
            // Store career (includes file upload)
            $career = $this->CareerRepository->storeCareer($request);

            // Store work experiences
            $this->CareerRepository->storeExperienceDetailsCareerAPI($request->all(), $career->id);

            // Prepare email data
            $emailData = $request->all();
            $emailData['upload_file'] = $career->upload_file;
            $emailData['work_experiences'] = json_decode($request->input('work_experiences'), true) ?? [];
            $candidateEmail = $request->input('email');
            $ownerEmails = array_filter(array_map('trim', explode(',', env('OFFICE_OWNER_EMAIL'))));

            // Validate owner emails
            if (empty($ownerEmails)) {
                throw new \Exception('No valid owner email addresses configured.');
            }

            // Dispatch email jobs
            SendCareerApplicationCandidateEmail::dispatch($candidateEmail, $emailData);
            SendCareerApplicationOwnerEmail::dispatch($ownerEmails, $emailData);

            return response()->json(['success' => 'Applied Successfully!!', 'filePath' => $career->upload_file], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to submit application: ' . $e->getMessage()], 500);
        }
    }
}