<?php

namespace Career\Repositories;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Career\Interfaces\CareerInterface;
use Career\Models\Career;
use Career\Models\CareerFollowup;
use Career\Models\CareerStatues;
use Career\Models\CareerExperienceDetail;


class CareerRepository implements CareerInterface
{
    protected $career;
    protected $careerFollowup;

    public function __construct(
        Career $career,
        CareerFollowup $careerFollowup,
    ) {
        $this->career = $career;
        $this->careerFollowup = $careerFollowup;
    }

    public function getStatusCounts()
    {
        $statuses = config('constants.STATUS', []);
        if (empty($statuses)) {
            throw new \Exception('Status constants configuration is missing.');
        }

        $counts = $this->career::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'OPEN' => $counts['OPEN'] ?? 0,
            'CLOSED' => $counts['CLOSED'] ?? 0,
            'REJECTED' => $counts['REJECTED'] ?? 0,
            'SHORTLISTED' => $counts['SHORTLISTED'] ?? 0,
            'INTERVIEW' => $counts['INTERVIEW'] ?? 0,
            'OFFER' => $counts['OFFER'] ?? 0,
            'HIRED' => $counts['HIRED'] ?? 0,
        ];
    }

    public function getAll($data)
    {
        $list = Career::select(
            'id',
            'first_name',
            'middle_name',
            'last_name',
            'contact_number',
            'email',
            'date',
            'title',
            'upload_file',
            'message',
            'status',
            'address',
            'date_of_birth',
            'marital_status',
            'qualification',
            'specialization',
            'hobbies',
            'expected_salary',
            'created_at',
            'updated_at',
            DB::raw("CONCAT(first_name, ' ', middle_name, ' ', last_name) AS full_name")
        );

        $list->when(!empty(trim($data['start_date'] ?? '')), function ($query) use ($data) {
            return $query->whereDate('created_at', '>=', \Carbon\Carbon::parse($data['start_date'])->toDateString());
        });

        $list->when(!empty(trim($data['end_date'] ?? '')), function ($query) use ($data) {
            return $query->whereDate('created_at', '<=', \Carbon\Carbon::parse($data['end_date'])->toDateString());
        });

        $list->when(!empty(trim($data['status'] ?? '')), function ($query) use ($data) {
            return $query->where('status', $data['status']);
        });

        $concatenatedColumns = [
            'full_name',
            'email',
            'contact_number',
            'title',
            'message',
            'address',
            'qualification',
            'specialization',
            'hobbies'
        ];
        if (method_exists($data, 'input')) {
            searchColumn($data->input('columns'), $list, $concatenatedColumns);
            orderColumn($data, $list, 'id');
        } else {
            searchColumn($data['columns'], $list, $concatenatedColumns);
            orderColumn($data, $list, 'id');
        }
        return $list;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('created_at', function ($data) {
                return date('d-M-Y h:i A', strtotime($data->created_at));
            })
            ->addColumn('full_name', function ($data) {
                return $data->full_name;
            })
            ->addColumn('contact_number', function ($data) {
                return $data->contact_number;
            })
            ->addColumn('email', function ($data) {
                return $data->email;
            })
            ->addColumn('date', function ($data) {
                return $data->date;
            })
            ->addColumn('title', function ($data) {
                return $data->title;
            })
            ->addColumn('upload_file', function ($data) {
                return $data->upload_file;
            })
            ->addColumn('message', function ($data) {
                return $data->message;
            })
            ->addColumn('address', function ($data) {
                return $data->address;
            })
            ->addColumn('transfer_to', function ($data) {
                if (Auth::user()->can('update career')) {
                    $option = '<select class="form-control career-status" style="width: 100% !important;" data-statusCareerid="' . $data->id . '">';

                    // OPEN
                    if ($data->status == "OPEN") {
                        $option .= '<option ' . ($data->status == "OPEN" ? "selected" : "") . '
                            value="' . config('constants.STATUS.OPEN') . '">' . config('constants.STATUS.OPEN') . '</option>';
                        $option .= '<option ' . ($data->status == "CLOSED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.CLOSED') . '">' . config('constants.STATUS.CLOSED') . '</option>';
                        $option .= '<option ' . ($data->status == "REJECTED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.REJECTED') . '">' . config('constants.STATUS.REJECTED') . '</option>';
                        $option .= '<option ' . ($data->status == "SHORTLISTED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.SHORTLISTED') . '">' . config('constants.STATUS.SHORTLISTED') . '</option>';
                        $option .= '<option ' . ($data->status == "INTERVIEW" ? "selected" : "") . '
                            value="' . config('constants.STATUS.INTERVIEW') . '">' . config('constants.STATUS.INTERVIEW') . '</option>';
                        $option .= '<option ' . ($data->status == "OFFER" ? "selected" : "") . '
                            value="' . config('constants.STATUS.OFFER') . '">' . config('constants.STATUS.OFFER') . '</option>';
                    }

                    // CLOSE
                    if ($data->status == "CLOSED") {
                        $option .= '<option ' . ($data->status == "CLOSED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.CLOSED') . '">' . config('constants.STATUS.CLOSED') . '</option>';
                        $option .= '<option ' . ($data->status == "OPEN" ? "selected" : "") . '
                            value="' . config('constants.STATUS.OPEN') . '">' . config('constants.STATUS.OPEN') . '</option>';
                    }

                    // REJECTED
                    if ($data->status == "REJECTED") {
                        $option .= '<option ' . ($data->status == "REJECTED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.REJECTED') . '">' . config('constants.STATUS.REJECTED') . '</option>';
                        $option .= '<option ' . ($data->status == "OPEN" ? "selected" : "") . '
                            value="' . config('constants.STATUS.OPEN') . '">' . config('constants.STATUS.OPEN') . '</option>';
                    }

                    // SHORTLISTED
                    if ($data->status == "SHORTLISTED") {
                        $option .= '<option ' . ($data->status == "SHORTLISTED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.SHORTLISTED') . '">' . config('constants.STATUS.SHORTLISTED') . '</option>';
                        $option .= '<option ' . ($data->status == "INTERVIEW" ? "selected" : "") . '
                            value="' . config('constants.STATUS.INTERVIEW') . '">' . config('constants.STATUS.INTERVIEW') . '</option>';
                    }

                    // INTERVIEW
                    if ($data->status == "INTERVIEW") {
                        $option .= '<option ' . ($data->status == "INTERVIEW" ? "selected" : "") . '
                            value="' . config('constants.STATUS.INTERVIEW') . '">' . config('constants.STATUS.INTERVIEW') . '</option>';
                        $option .= '<option ' . ($data->status == "OFFER" ? "selected" : "") . '
                            value="' . config('constants.STATUS.OFFER') . '">' . config('constants.STATUS.OFFER') . '</option>';
                        $option .= '<option ' . ($data->status == "REJECTED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.REJECTED') . '">' . config('constants.STATUS.REJECTED') . '</option>';
                    }

                    // OFFER
                    if ($data->status == "OFFER") {
                        $option .= '<option ' . ($data->status == "OFFER" ? "selected" : "") . '
                            value="' . config('constants.STATUS.OFFER') . '">' . config('constants.STATUS.OFFER') . '</option>';
                        $option .= '<option ' . ($data->status == "HIRED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.HIRED') . '">' . config('constants.STATUS.HIRED') . '</option>';
                        $option .= '<option ' . ($data->status == "REJECTED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.REJECTED') . '">' . config('constants.STATUS.REJECTED') . '</option>';
                    }

                    // HIRED
                    if ($data->status == "HIRED") {
                        $option .= '<option ' . ($data->status == "HIRED" ? "selected" : "") . '
                            value="' . config('constants.STATUS.HIRED') . '">' . config('constants.STATUS.HIRED') . '</option>';
                    }

                    $option .= '</select>';
                    return $option;
                }
            })
            ->addColumn('action', function ($data) {
                $button = '';

                if (Auth::user()->can('manage career followups')) {
                    $button .= '<a title="Follow Ups" href="' . route('career.followups.show', $data->id) . '" class="btn followup">
                    <i class="fas fa-plus"></i><span class="badge badge-info navbar-badge">' . $data->careerFollowups()->count() . '</span></a>';
                }

                if (Auth::user()->can('update career')) {
                    $button .= '<button data-toggle="modal"
                                    data-target="#newCareerEntry"
                                    data-editCareerid="' . $data->id . '"
                                    class="btn editCareerEntry">
                                    <i class="fas fa-edit"></i>
                                </button>';
                }

                if (Auth::user()->can('delete career')) {
                    $button .= '<button data-careerID="' . $data->id . '"
                                    class="btn deleteCareer">
                                    <i class="fas fa-trash"></i>
                                </button>';
                }

                if (Auth::user()->can('read careerStatues')) {
                    $button .= '<button data-toggle="modal"
                                    data-target="#newCareerEntry"
                                    data-careerId="' . $data->id . '"
                                    class="btn viewStatusHistory">
                                    <i class="fas fa-history"></i>
                                </button>';
                }

                if (Auth::user()->can('read careerDetails')) {
                    $button .= '<button data-toggle="modal"
                                    data-target="#newCareerEntry"
                                    data-careerId="' . $data->id . '"
                                    class="btn viewCareerDetails">
                                    <i class="fas fa-eye"></i>
                                </button>';
                }

                return $button;
            })
            ->rawColumns(['action', 'transfer_to'])
            ->make(true);
    }

    public function storeCareer($data)
    {
        $path = null;

        if ($data->hasFile('upload_file')) {
            $file = $data->file('upload_file');
            $fileName = $file->getClientOriginalName();
            $destinationPath = public_path('storage/careers');
            $file->move($destinationPath, $fileName);
            $path = 'storage/careers/' . $fileName;
        }
        $data['status'] = config('constants.STATUS.OPEN');
        return Career::create([
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'],
            'last_name' => $data['last_name'],
            'contact_number' => $data['contact_number'],
            'email' => $data['email'],
            'date' => $data['date'],
            'title' => $data['title'],
            'upload_file' => $path,
            'message' => $data['message'],
            'status' => $data['status'],
            'address' => $data['address'],
            'date_of_birth' => $data['date_of_birth'],
            'marital_status' => $data['marital_status'],
            'college_name' => $data['college_name'],
            'qualification' => $data['qualification'],
            'specialization' => $data['specialization'],
            'hobbies' => $data['hobbies'],
            'current_salary' => $data['current_salary'],
            'expected_salary' => $data['expected_salary'],
        ]);
    }

    public function updateCareer($data, $id)
    {
        $updatedata = $this->findByid($id);
        $updateData = $data->all();
        if ($data->hasFile('upload_file')) {
            $file = $data->file('upload_file');
            $fileName = $file->getClientOriginalName();
            $destinationPath = public_path('storage/careers');
            $file->move($destinationPath, $fileName);
            $updateData['upload_file'] = 'storage/careers/' . $fileName;
        }
        $updatedata->update($updateData);
        if (isset($data['experience_ids'])) {
            $this->updateExperienceDetailsCareer($data->all(), $id);
        }

        return $updatedata;
    }

    public function updateExperienceDetailsCareer($data, $careerId)
    {
        $existingIds = CareerExperienceDetail::where('career_id', $careerId)->pluck('id')->toArray();
        $submittedIds = array_filter($data['experience_ids'] ?? [], 'is_numeric');

        $idsToDelete = array_diff($existingIds, $submittedIds);
        if (!empty($idsToDelete)) {
            CareerExperienceDetail::whereIn('id', $idsToDelete)->delete();
        }

        foreach ($data['designation'] as $key => $designation) {
            if (empty($designation)) {
                continue;
            }

            $experienceData = [
                'career_id' => $careerId,
                'work_experience' => $data['work_experience'][$key] ?? null,
                'previous_company' => $data['previous_company'][$key] ?? null,
                'start_duration' => $data['start_duration'][$key] ?? null,
                'end_duration' => $data['end_duration'][$key] ?? null,
                'designation' => $designation,
            ];

            if (!empty($data['experience_ids'][$key])) {
                CareerExperienceDetail::where('id', $data['experience_ids'][$key])
                    ->update($experienceData);
            } else {
                CareerExperienceDetail::create($experienceData);
            }
        }
    }

    public function storeExperienceDetailsCareer($datas, $id)
    {
        foreach ($datas['designation'] as $key => $designation) {
            if (
                empty($designation) &&
                empty($datas['work_experience'][$key]) &&
                empty($datas['previous_company'][$key]) &&
                empty($datas['start_duration'][$key]) &&
                empty($datas['end_duration'][$key])
            ) {
                continue; 
            }
            CareerExperienceDetail::create([
                'career_id' => $id,
                'work_experience' => $datas['work_experience'][$key],
                'previous_company' => $datas['previous_company'][$key],
                'start_duration' => $datas['start_duration'][$key],
                'end_duration' => $datas['end_duration'][$key],
                'designation' => $designation,
            ]);
        }
    }

    public function storeExperienceDetailsCareerAPI($datas, $id)
    {
        if (is_string($datas['work_experiences'])) {
            $datas['work_experiences'] = json_decode($datas['work_experiences'], true);
        }
        foreach ($datas['work_experiences'] as $exp) {
            if (
                empty($exp['designation']) &&
                empty($exp['work_experience']) &&
                empty($exp['previous_company']) &&
                empty($exp['start_duration']) &&
                empty($exp['end_duration'])
            ) {
                continue;
            }

            CareerExperienceDetail::create([
                'career_id' => $id,
                'work_experience' => $exp['work_experience'],
                'previous_company' => $exp['previous_company'],
                'start_duration' => $exp['start_duration'],
                'end_duration' => $exp['end_duration'],
                'designation' => $exp['designation'],
            ]);
        }
    }

    public function deleteExperienceDetail($id)
    {
      $experienceDetail = CareerExperienceDetail::find($id);
      if (!$experienceDetail) {
          return ['error' => 'Record not found.'];
      }
      $experienceDetail->delete();
      return ['success' => 'Record deleted successfully.'];
    }

    public function getCareerExperienceById($id)
    {
      return CareerExperienceDetail::where('career_id', $id)->first();
    }

    public function findByid($id)
    {
        return $this->career::with('experienceDetails')->find($id);
    }

    public function updateStatus($data, $id)
    {
        $updatedata = $this->findByid($id);
        $data['updated_by'] = Auth::user()->id;
        $updatedata->update(['status' => $data['status']]);

        CareerStatues::create([
            'career_id'  => $id,
            'status'     => $data['status'],
            'created_by' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
            'created_at' => now(),
        ]);
    }

    public function showFollowup($careerid, $request)
    {
        $list = $this->careerFollowup::where('career_id', $careerid);

        searchColumn($request->input('columns'), $list);
        $list->orderBy('id', 'desc');

        return $list;
    }

    public function createFollowup($data, $careerid)
    {
        $data['career_id'] = $careerid;
        $data['created_by'] =  Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $data['status'] = config('constants.STATUS.PENDING');
        $this->careerFollowup::create($data);
    }

    public function updateStatusFollowup($data, $id)
    {
        $updateFollowupdata = $this->followupfindByid($id);
        if (!$updateFollowupdata) {
            \Log::error('Career followup record not found for ID: ' . $id);
            throw new \Exception('Followup record not found.');
        }
        $data['updated_by'] = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $updateFollowupdata->update(['status' => $data['status'], 'updated_by' => $data['updated_by']]);
    }

    public function followupfindByid($id)
    {
        return $this->careerFollowup::find($id);
    }

    public function getFollowUpDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('date', function ($data) {
                return date_formatter($data->date) . " " . $data->time;
            })
            ->addColumn('notes', function ($data) {
                return $data->notes;
            })
            ->addColumn('created_by', function ($data) {
                return $data->created_by;
            })
            ->addColumn('updated_by', function ($data) {
                return $data->updated_by;
            })
            ->addColumn('status', function ($data) {
                if ($data->status == "PENDING") {
                    return '<button data-statusFollowupid="' . $data->id . '" value="DONE" class="btn folloup-status" style="border: 1px solid;"><i class="fas fa-check"></i> Mark As Done</button>';
                } else {
                    return '<span class="badge badge-success">DONE</span>';
                }
            })
            ->addColumn('action', function ($data) {
            $button = '';
            if ($data->status == "PENDING") {
                if (Auth::user()->can('update career followups')) {
                    $button .= '<button data-Followupid="' . $data->id . '" class="editFollowup btn"><i class="fas fa-edit"></i></button>';
                }
                if (Auth::user()->can('delete career followups')) {
                    $button .= '<button data-Followupid="' . $data->id . '" class="deleteFollowp btn"><i class="fas fa-trash"></i></button>';
                }
            }
            return $button;
        })->rawColumns(['action', 'status'])
        ->make(true);
    }

    public function checkJobExist($email, $title) {
        return $this->career::where('email', $email)->where('title', $title)->first();
    }

    public function getFollowupForEdit($id)
    {
        return $this->careerFollowup::find($id);
    }

    public function updateFollowup($data, $id)
    {
        $followup = $this->followupfindByid($id);
        $data['updated_by'] = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $followup->update([
            'notes' => $data['notes'],
            'date' => $data['date'],
            'time' => $data['time'],
        ]);
        return $followup;
    }
}