<?php

namespace Passbook\Http\Controllers;

use App\Http\Controllers\Controller;
use ExpenseType\Repositories\ExpenseTypeRepository;
use Illuminate\Http\Request;
use Passbook\Models\Passbook;

class PassbookController extends Controller
{
    protected $expenseTypeRepository;
    public function __construct(ExpenseTypeRepository $expenseTypeRepository)
    {
        $this->middleware('permission:manage passbook', ['only' => ['index']]);
        $this->middleware('permission:export passbook data', ['only' => ['exportPassbook']]);
        $this->expenseTypeRepository = $expenseTypeRepository;
    }

    public function passbookQuery(Request $request)
    {
        $year = geActiveYearName();

        $list = Passbook::whereDate("date", '>=',  $year->start_date)
            ->whereDate("date", '<=',  $year->end_date)
            ->when(!empty($request->start_date), function ($query) use ($request) {
                return $query->whereDate('date', '>=', $request->start_date);
            })
            ->when(!empty($request->end_date), function ($query) use ($request) {
                return $query->whereDate('date', '<=', $request->end_date);
            })
            ->when(!empty($request->source), function ($query) use ($request) {
                return $query->where(function ($query) use ($request) {
                    foreach ($request->source as $source) {
                        $query->orWhere('source', 'LIKE', "%{$source}%");
                    }
                });
            })   
            ->when(!empty($request->payment_mode), function ($query) use ($request) {
                return $query->whereIn('payment_mode', $request->payment_mode);
            })         
            ->select(
                'pid',
                'name',
                'source',
                'credit',
                'debit',
                'date',
                'taken_by',
                'user_id',
                'payment_mode'
            );


        searchColumn($request->input('columns'), $list);
        orderColumn($request, $list, 'passbook.date');

        return $list;
    }

    public function index(Request $request)
    {
        $list = $this->passbookQuery($request);
        $expenseTypes = $this->expenseTypeRepository->getExpenseTypes();

        $totalCreditAmount = number_format($list->sum('credit'), 2, '.', ',');
        $totalDebitAmount = number_format($list->sum('debit'), 2, '.', ',');

        $list = $list->distinct();
        if (request()->ajax()) {
            return datatables()->of($list)
                ->addColumn('name', function ($data) {
                    return $data->name;
                })
                ->addColumn('pid', function ($data) {
                    $parts = explode('_', $data->pid);
                    $type = $parts[0];
                    $id = $parts[1];

                    $button = '';
                    if ($type == "ENQ") {
                        $button .= '<a href="' . route('career.payments.receipt', $id ) . '" class="btn"><i class="fas fa-eye"></i></a>';
                    } else if ($type == "FEES") {
                        $button .= '<a href="'.route('studentPaymentReceipt', $id).'" class="btn">
                        <i class="fas fa-eye"></i></a>';
                    } else if ($type == "SALARY") {
                        $button .= '<a href="' . route('salaryslip', [$data->user_id, $id]) . '" class="btn">
                        <i class="fas fa-eye"></i></a>';
                    }

                    return $button;

                })
                ->addColumn('source', function ($data) {
                    return $data->source;
                })
                ->addColumn('credit', function ($data) {
                    return '<span class="badge badge-success">' . number_format($data->credit, 2) . '</span>';
                })
                ->addColumn('debit', function ($data) {
                    return '<span class="badge badge-danger">' . number_format($data->debit, 2) . '</span>';
                })
                ->addColumn('date', function ($data) {
                    return $data->date;
                })
                ->addColumn('taken_by', function ($data) {
                    return $data->taken_by;
                })
                ->addColumn('payment_mode', function ($data) {
                    return $data->payment_mode;
                })->rawColumns(['action', 'credit', 'debit', 'pid'])
                ->with([
                    'total_credit_amount' => $totalCreditAmount,
                    'total_debit_amount' => $totalDebitAmount
                ])
                ->make(true);
        }
        return view('Passbook::index', compact('expenseTypes'));
    }

    public function exportPassbook(Request $request)
    {
        $passbook = $this->passbookQuery($request)->get();
        return commonExport($passbook, 'Passbook.export', 'Passbook');
    }
}
