<?php

namespace Job\Repositories;

use Illuminate\Support\Facades\Auth;
use Job\Interfaces\JobInterface;
use Job\Models\Job;

class JobRepository implements JobInterface
{
    protected $job;
    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    public function getAll($request)
    {
        $jobs = $this->job::query();
        
        searchColumn($request->input('columns'), $jobs);
        orderColumn($request, $jobs, 'career_jobs.id');

        return $jobs;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('job_title', function ($data) {
                return $data->job_title;
            })
            ->addColumn('description', function ($data) {
                return $data->description;
            })
            ->addColumn('created_by', function ($data) {
                return $data->created_by;
            })
            ->addColumn('action', function ($data) {
                $button = '';
                if (Auth::user()->can('update job')) {
                    $button .= '<button data-toggle="modal"
                                    data-target="#newJobEntry"
                                    data-editJobid="' . $data->id . '"
                                    class="btn editJobEntry">
                                    <i class="fas fa-edit"></i>
                                </button>';
                }
                if (Auth::user()->can('delete job')) {
                    $button .= '<button type="button"
                    class="deleteJobEntry btn" title="Delete"
                    data-jobid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                }
                return $button;
            })->rawColumns(['action','description'])
            ->make(true);
    }

    public function storeJob($request)
    {
        Job::create([
            'job_title'     => $request['job_title'],
            'description'   => $request['description'],
            'created_by' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
            'created_at' => now(),
        ]);
    }

    public function updateJob($data, $id)
    {
        $updatedata = $this->getJobById($id);
        $updatedata->update($data->all());
    }

    public function getJobById($id)
    {
        return $this->job::Find($id);
    }

    public function getAllJobs()
    {
        return $this->job::select('id', 'job_title', 'description', 'short_description')->get();
    }
}
