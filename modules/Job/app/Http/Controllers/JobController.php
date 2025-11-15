<?php

namespace Job\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Job\Http\Requests\CreateJobRequest;
use Job\Interfaces\JobInterface;
use Job\Repositories\JobRepository;

class JobController extends Controller
{
    protected $jobRepository;

    public function __construct(JobRepository $jobRepository)
    {
        $this->middleware('permission:read job', ['only' => ['index']]);
        $this->middleware('permission:create job', ['only' => ['create', 'store']]);
        $this->middleware('permission:delete job', ['only' => ['delete','destroy']]);
        $this->middleware('permission:update job', ['only' => ['edit', 'update']]);
        $this->jobRepository = $jobRepository;
    }
   
    public function index(Request $request)
    {
        if (request()->ajax()) {
            $list = $this->jobRepository->getAll($request);
            return $this->jobRepository->getDatatable($list);
            dd($list);
        }
      return view('Job::index');
    }

    public function create()
    {
        return view('Job::create');
    }

    public function store(CreateJobRequest $request)
    {
        $this->jobRepository->storeJob($request);
        return response()->json(['success' => 'Job Added Successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->jobRepository->getJobById($id);
        return view('Job::edit', compact('data'));
    }

    public function update(CreateJobRequest $request, $id)
    {
        $this->jobRepository->updateJob($request, $id);
        return response()->json(['success' => 'Job Updated Successfully!!']);
    }

    public function destroy($id)
    {
        $job = $this->jobRepository->getJobById($id);
        $job->delete($id);
        return response()->json(['success' => 'Job deleted successfully!!']);
    }

    public function getAllJobs()
    {
        $data = $this->jobRepository->getAllJobs();
        return response()->json(['success' => 'Job fetched successfully!!', 'data' => $data]);
    }

    public function getJobsById($id)
    {
        $data = $this->jobRepository->getJobById($id);
        return response()->json(['success' => 'Job fetched successfully!!', 'data' => $data]);
    }
}
