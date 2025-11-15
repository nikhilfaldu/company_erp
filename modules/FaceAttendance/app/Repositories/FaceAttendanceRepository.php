<?php

namespace FaceAttendance\Repositories;

use FaceAttendance\Models\FaceAttendance;
use FaceAttendance\Interfaces\FaceAttendanceInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FaceAttendanceRepository implements FaceAttendanceInterface
{
    protected $faceAttendance;
    public function __construct(FaceAttendance $faceAttendance)
    {
        $this->faceAttendance = $faceAttendance;
    }

    public function getAll($request)
    {
        $faceAttendances = $this->faceAttendance::query()
            ->leftJoin('users', 'users.id', '=', 'face_attendance.user_id')
            ->leftJoin('department', 'department.id', '=', 'users.department_id')
            ->select('face_attendance.*', DB::raw("CONCAT(users.first_name, ' ', users.last_name) as user_name"))
            ->orderByDesc('face_attendance.id');

        if ($request->start_date) {
            $faceAttendances->whereDate('face_attendance.time_in', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $faceAttendances->whereDate('face_attendance.time_in', '<=', $request->end_date);
        }
        if ($request->username) {
            $faceAttendances->where('users.id', $request->username);
        }
        if ($request->department) {
            $faceAttendances->where('users.department_id', $request->department);
        }

        searchColumn($request->input('columns'), $faceAttendances, ['user_name']);
        orderColumn($request, $faceAttendances, 'user_name');

        return $faceAttendances;
    }


    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('user_name', function ($data) {
                return $data->user_name;
            })

            ->addColumn('time_in', function ($data) {
                return $data->time_in
                    ? \Carbon\Carbon::parse($data->time_in)->format('d-m-Y (h:i:s A)')
                    : '-';
            })
            ->addColumn('time_out', function ($data) {
                return $data->time_out
                    ? \Carbon\Carbon::parse($data->time_out)->format('d-m-Y (h:i:s A)')
                    : '-';
            })
            ->addColumn('total_hours', function ($data) {
                if (!$data->time_in || !$data->time_out) {
                    return '-';
                }

                $in = \Carbon\Carbon::parse($data->time_in);
                $out = \Carbon\Carbon::parse($data->time_out);

                $diffInMinutes = $out->diffInMinutes($in);
                $hours = floor($diffInMinutes / 60);
                $minutes = $diffInMinutes % 60;

                return $hours . 'h ' . $minutes . 'm';
            })
            ->addColumn('action', function ($data) {
                $button = '';
                if (Auth::user()->can('delete face attendance')) {
                    $button .= '<button type="button"
                class="deleteAttendanceEntry btn" title="Delete"
                data-faceAttendanceid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                }
                return $button;
            })
            ->rawColumns(['file', 'action'])
            ->make(true);
    }

    public function checkAttendance($userId, $date)
    {
        return $this->faceAttendance::where('user_id', $userId)
            ->whereDate('time_in', $date)
            ->first();
    }

    public function storeAttendance($data)
    {
        return $this->faceAttendance::create([
            'user_id' => $data['user_id'],
            'time_in' => $data['time_in'],
            'time_out' => $data['time_out'] ?? null,
        ]);
    }

    public function updateAttendance($id, $data)
    {
        $attendance = $this->faceAttendance::findOrFail($id);
        $attendance->update([
            'time_out' => $data['time_out'],
        ]);
        return $attendance;
    }

    public function deleteAttendance($id)
    {
        $attendance = $this->faceAttendance::findOrFail($id);
        $attendance->delete();
    }
}
