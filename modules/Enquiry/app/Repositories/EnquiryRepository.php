<?php

namespace Enquiry\Repositories;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Enquiry\Interfaces\EnquiryInterface;
use Enquiry\Models\Enquiry;
use Enquiry\Models\EnquiryFeeSetup;
use Enquiry\Models\EnquiryFollowup;

class EnquiryRepository implements EnquiryInterface
{
    protected $enquiry;
    protected $enquiryFollowup;

    public function __construct(
        Enquiry $enquiry,
        EnquiryFollowup $enquiryFollowup,
    ) {
        $this->enquiry = $enquiry;
        $this->enquiryFollowup = $enquiryFollowup;
    }

    public function getAll($data)
    {
        $list = Enquiry::select(
            'enquiry.id',
            'enquiry.type',
            'enquiry.first_name',
            'enquiry.middle_name',
            'enquiry.last_name',
            'enquiry.contact_number',
            'enquiry.school_name',
            'enquiry.enquiry_for',
            'enquiry.email',
            'enquiry.address',
            'enquiry.comment',
            'enquiry.status',
            'enquiry.created_at',
            'enquiry.updated_at',
            DB::raw("CONCAT(COALESCE(enquiry.first_name, ''), ' ', COALESCE(enquiry.middle_name, ''), ' ', COALESCE(enquiry.last_name, '')) AS full_name")
        );

        // Ensure status is valid or default to OPEN
        $validStatuses = [
            config('constants.STATUS.OPEN'),
            config('constants.STATUS.CLOSED'),
            config('constants.STATUS.CONTACTED'),
            config('constants.STATUS.ENROLLED')
        ];
        $status = !empty(trim($data['status'] ?? '')) && in_array($data['status'], $validStatuses)
            ? $data['status']
            : config('constants.STATUS.OPEN');

        $list->where('enquiry.status', $status);

        $list->when(!empty(trim($data['start_date'] ?? '')), function ($query) use ($data) {
            return $query->whereDate('enquiry.created_at', '>=', \Carbon\Carbon::parse($data['start_date'])->toDateString());
        });

        $list->when(!empty(trim($data['end_date'] ?? '')), function ($query) use ($data) {
            return $query->whereDate('enquiry.created_at', '<=', \Carbon\Carbon::parse($data['end_date'])->toDateString());
        });

        $list->when(!empty(trim($data['enq_type'] ?? '')), function ($query) use ($data) {
            return $query->where('enquiry.type', $data['enq_type']);
        });
        $concatenatedColumns = [
            'type',
            'full_name',
            'contact_number',
            'school_name',
            'enquiry_for',
            'email',
            'address',
            'comment'
        ];

        if (method_exists($data, 'input')) {
            searchColumn($data->input('columns'), $list, $concatenatedColumns);
            orderColumn($data, $list, 'enquiry.id');
        } else {
            searchColumn($data['columns'], $list, $concatenatedColumns);
            orderColumn($data, $list, 'enquiry.id');
        }

        return $list;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('enquiry.created_at', function ($data) {
                return date('d-M-Y h:i A', strtotime($data->created_at));
            })
            ->addColumn('full_name', function ($data) {
                return $data->full_name ? trim($data->full_name) : 'N/A';
            })
            ->addColumn('type', function ($data) {
                return $data->type ?? 'N/A';
            })
            ->addColumn('contact_number', function ($data) {
                return $data->contact_number ?? 'N/A';
            })
            ->addColumn('email', function ($data) {
                return $data->email ?? 'N/A';
            })
            ->addColumn('school_name', function ($data) {
                return $data->type == "School" ? ($data->school_name ?? 'N/A') : ($data->enquiry_for ?? 'N/A');
            })
            ->addColumn('enquiry_for', function ($data) {
                return $data->enquiry_for ?? 'N/A';
            })
            ->addColumn('comment', function ($data) {
                return $data->comment ?? 'N/A';
            })
            ->addColumn('address', function ($data) {
                return $data->address ?? 'N/A';
            })
            ->addColumn('transfer_to', function ($data) {
                if (Auth::user()->can('update enquiry')) {
                    $option = '<select class="form-control enquiry-status" style="width: 100% !important;" data-statusEnquiryid="' . $data->id . '">';
                    if ($data->status == config('constants.STATUS.OPEN')) {
                        $option .= '<option value="' . config('constants.STATUS.OPEN') . '" selected>OPEN</option>';
                        $option .= '<option value="' . config('constants.STATUS.CLOSED') . '">CLOSED</option>';
                        $option .= '<option value="' . config('constants.STATUS.CONTACTED') . '">CONTACTED</option>';
                        $option .= '<option value="' . config('constants.STATUS.ENROLLED') . '">ENROLLED</option>';
                    } elseif ($data->status == config('constants.STATUS.CLOSED')) {
                        $option .= '<option value="' . config('constants.STATUS.CLOSED') . '" selected>CLOSED</option>';
                        $option .= '<option value="' . config('constants.STATUS.OPEN') . '">OPEN</option>';
                    } elseif ($data->status == config('constants.STATUS.CONTACTED')) {
                        $option .= '<option value="' . config('constants.STATUS.CONTACTED') . '" selected>CONTACTED</option>';
                        $option .= '<option value="' . config('constants.STATUS.ENROLLED') . '">ENROLLED</option>';
                        $option .= '<option value="' . config('constants.STATUS.CLOSED') . '">CLOSED</option>';
                    } elseif ($data->status == config('constants.STATUS.ENROLLED')) {
                        $option .= '<option value="' . config('constants.STATUS.ENROLLED') . '" selected>ENROLLED</option>';
                        $option .= '<option value="' . config('constants.STATUS.CLOSED') . '">CLOSED</option>';
                    }
                    $option .= '</select>';
                    return $option;
                }
                return 'N/A';
            })
            ->addColumn('action', function ($data) {
                $button = '';
                if (Auth::user()->can('manage enquiry followups')) {
                    $button .= '<a title="Follow Ups" href="' . route('enquiry.followups.show', $data->id) . '" class="btn followup">
                    <i class="fas fa-plus"></i><span class="badge badge-info navbar-badge">' . $data->enquiryFollowups()->count() . '</span></a>';
                }
                if (Auth::user()->can('update enquiry')) {
                    $button .= '<button data-toggle="modal" data-target="#newEnquiryEntry" data-editEnquiryid="' . $data->id . '" class="btn editEnquiryEntry">
                    <i class="fas fa-edit"></i></button>';
                }
                if (Auth::user()->can('delete enquiry')) {
                    $button .= '<button data-enquiryID="' . $data->id . '" class="btn deleteEnquiry">
                    <i class="fas fa-trash"></i></button>';
                }
                return $button ?: 'N/A';
            })
            ->rawColumns(['action', 'transfer_to'])
            ->make(true);
    }

    public function storeEnquiry($data)
    {
        $data['status'] = config('constants.STATUS.OPEN');
        return Enquiry::create([
            'type' => $data['type'] ?? null,
            'first_name' => $data['first_name'] ?? null,
            'middle_name' => $data['middle_name'] ?? null,
            'last_name' => $data['last_name'] ?? null,
            'contact_number' => $data['contact_number'] ?? null,
            'school_name' => $data['school_name'] ?? null,
            'enquiry_for' => $data['enquiry_for'] ?? null,
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'comment' => $data['comment'] ?? null,
            'status' => $data['status'],
        ]);
    }

    public function updateEnquiry($data, $id)
    {
        $enquiry = $this->findById($id);
        $enquiry->update([
            'type' => $data['type'] ?? $enquiry->type,
            'first_name' => $data['first_name'] ?? $enquiry->first_name,
            'middle_name' => $data['middle_name'] ?? $enquiry->middle_name,
            'last_name' => $data['last_name'] ?? $enquiry->last_name,
            'contact_number' => $data['contact_number'] ?? $enquiry->contact_number,
            'school_name' => $data['school_name'] ?? $enquiry->school_name,
            'enquiry_for' => $data['enquiry_for'] ?? $enquiry->enquiry_for,
            'email' => $data['email'] ?? $enquiry->email,
            'address' => $data['address'] ?? $enquiry->address,
            'comment' => $data['comment'] ?? $enquiry->comment,
            'status' => $data['status'] ?? $enquiry->status,
        ]);
        return $enquiry;
    }

    public function findById($id)
    {
        return $this->enquiry::findOrFail($id);
    }

    public function updateStatus($data, $id)
    {
        $enquiry = $this->findById($id);
        $data['updated_by'] = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $enquiry->update(['status' => $data['status']]);
    }

    public function getStatusCounts()
    {
        try {
            $counts = $this->enquiry
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();

            return [
                config('constants.STATUS.OPEN') => $counts[config('constants.STATUS.OPEN')] ?? 0,
                config('constants.STATUS.CLOSED') => $counts[config('constants.STATUS.CLOSED')] ?? 0,
                config('constants.STATUS.CONTACTED') => $counts[config('constants.STATUS.CONTACTED')] ?? 0,
                config('constants.STATUS.ENROLLED') => $counts[config('constants.STATUS.ENROLLED')] ?? 0,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch enquiry status counts: ' . $e->getMessage());
            throw $e;
        }
    }

    public function showFollowup($enqid, $request)
    {
        $list = $this->enquiryFollowup::where('enquiry_id', $enqid);

        searchColumn($request->input('columns'), $list);
        orderColumn($request, $list, 'enquiry_followups.id');

        return $list;
    }

    public function createFollowup($data, $enqid)
    {
        $data['enquiry_id'] = $enqid;
        $data['created_by'] = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $data['status'] = config('constants.STATUS.PENDING');
        $this->enquiryFollowup::create($data);
    }

    public function updateStatusFollowup($data, $id)
    {
        $updateFollowupdata = $this->followupfindByid($id);
        $data['updated_by'] = Auth::user()->first_name . ' ' . Auth::user()->last_name;
        $updateFollowupdata->update(['status' => $data['status'], 'updated_by' => $data['updated_by']]);
    }

    public function followupfindByid($id)
    {
        return $this->enquiryFollowup::find($id);
    }

    public function getFollowUpDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('date', function ($data) {
                return $data->date ? date_formatter($data->date) . " " . $data->time : 'N/A';
            })
            ->addColumn('notes', function ($data) {
                return $data->notes ?? 'N/A';
            })
            ->addColumn('created_by', function ($data) {
                return $data->created_by ?? 'N/A';
            })
            ->addColumn('updated_by', function ($data) {
                return $data->updated_by ?? 'N/A';
            })
            ->addColumn('status', function ($data) {
                if ($data->status == config('constants.STATUS.PENDING')) {
                    return '<button data-statusFollowupid="' . $data->id . '" value="DONE" class="btn folloup-status" style="border: 1px solid;"><i class="fas fa-check"></i> Mark As Done</button>';
                } else {
                    return '<span class="badge badge-success">DONE</span>';
                }
            })
            ->addColumn('action', function ($data) {
                if ($data->status == config('constants.STATUS.PENDING')) {
                    return '<button data-Followupid="' . $data->id . '" class="deleteFollowp btn"><i class="fas fa-trash"></i></button>';
                }
                return '';
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    public function checkEnquiryExist($email, $type)
    {
        return $this->enquiry::where('email', $email)->where('type', $type)->first();
    }
}