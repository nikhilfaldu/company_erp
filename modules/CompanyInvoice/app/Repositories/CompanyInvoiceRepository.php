<?php

namespace CompanyInvoice\Repositories;

use CompanyInvoice\Http\Controllers\CompanyInvoiceController;
use CompanyInvoice\Interfaces\CompanyInvoiceInterface;
use CompanyInvoice\Models\CompanyInvoice;
use CompanyInvoice\Models\CompanyInvoiceAmountDetails;
use Illuminate\Support\Facades\Auth;

class CompanyInvoiceRepository implements CompanyInvoiceInterface
{
    protected $companyInvoice;

    public function __construct(CompanyInvoice $companyInvoice)
    {
        $this->companyInvoice = $companyInvoice;
    }

    public function getAll($request)
    {
        $companyInvoice = $this->companyInvoice::query();

        searchColumn($request->input('columns'), $companyInvoice);
        orderColumn($request, $companyInvoice, 'company_invoices.id');

        return $companyInvoice;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('invoice_date', function ($data) {
                return $data->invoice_date;
            })
            ->addColumn('company_name', function ($data) {
                return $data->company_name;
            })
            ->addColumn('company_address', function ($data) {
                return $data->company_address;
            })
            ->addColumn('state', function ($data) {
                return $data->state;
            })
            ->addColumn('gst_no', function ($data) {
                return $data->gst_no;
            })
            ->addColumn('pan_no', function ($data) {
                return $data->pan_no;
            })
            ->addColumn('action', function ($data) {
                $button = "";
                if (Auth::user()->can('update company invoice')) {
                    $button .= '<button data-toggle="modal" data-target="#newInvoiceEntry" data-invoice-id="' . $data->id . '" type="button" class="editInvoiceEntry btn" title="Edit"><i class="fa fa-edit"></i></button>';
                }
                if (Auth::user()->can('delete company invoice')) {
                    $button .= '<button type="button" class="deleteCompanyInvoiceEntry btn" title="Delete" data-deleteCompanyInvoiceid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                }
                if (Auth::user()->can('read company invoice slip')) {
                    $button .= '<a class="btn" title="View" href="' . route("company-invoice.companyInvoiceSlip", $data->id) . '"><i class="fa fa-eye"></i></a>';
                }
                return $button;
            })->rawColumns(['action'])
            ->make(true);
    }

    public function createInvoice($data)
    {
        return CompanyInvoice::create([
            'invoice_date' => $data['invoice_date'],
            'company_name' => $data['company_name'],
            'company_address' => $data['company_address'],
            'state' => $data['state'],
            'gst_no' => $data['gst_no'],
            'pan_no' => $data['pan_no'],
        ]);
    }

    public function storeInvoiceAmountDetails($datas, $invoiceId)
    {
        foreach ($datas['hsn_sac_description'] as $key => $hsn) {
            $rateType = $datas['rate_type'][$key] ?? null;
            if (
                empty($hsn) &&
                empty($datas['rate_with_gst'][$key]) &&
                empty($datas['rate_without_gst'][$key]) &&
                empty($datas['discount'][$key]) &&
                empty($datas['quantity'][$key]) &&
                empty($rateType)
            ) {
                continue;
            }

            if (!in_array($rateType, ['with_gst', 'without_gst'])) {
                continue;
            }

            $parts = explode(' - ', $hsn);
            $hsnCode = $parts[0] ?? null;
            $description = $parts[1] ?? null;

            $amountData = [
                'company_invoice_id'   => $invoiceId,
                'hsn_sac_code'         => $hsnCode,
                'hsn_sac_description'  => $description,
                'rate_with_gst'        => $rateType === 'with_gst' ? ($datas['rate_with_gst'][$key] ?? 0) : null,
                'rate_without_gst'     => $rateType === 'without_gst' ? ($datas['rate_without_gst'][$key] ?? 0) : null,
                'discount'             => $datas['discount'][$key] ?? 0,
                'quantity'             => $datas['quantity'][$key] ?? 0,
            ];

            CompanyInvoiceAmountDetails::create($amountData);
        }
    }

    public function getInvoiceById($id)
    {
        return CompanyInvoice::with('invoiceDetails')->find($id);
    }

    public function updateInvoice($id, $data)
    {
        $invoice = $this->getInvoiceById($id);

        $invoiceFields = [
            'invoice_date' => $data->invoice_date,
            'company_name' => $data->company_name,
            'company_address' => $data->company_address,
            'state' => $data->state,
            'gst_no' => $data->gst_no,
            'pan_no' => $data->pan_no,
        ];

        $invoice->fill($invoiceFields);

        if ($invoice->isDirty()) {
            $invoice->save();
        }

        if (!empty($data['amount_ids']) || !empty($data['hsn_sac_description'])) {
            $this->updateCompanyInvoiceDetails($data, $id);
        }
        return $invoice;
    }

    public function updateCompanyInvoiceDetails($data, $invoiceId)
    {
        $existingIds = CompanyInvoiceAmountDetails::where('company_invoice_id', $invoiceId)->pluck('id')->toArray();
        $submittedIds = [];
        foreach ($data['amount_ids'] ?? [] as $key => $amountId) {
            if (is_numeric($amountId)) {
                $recordExists = CompanyInvoiceAmountDetails::where('id', $amountId)
                    ->where('company_invoice_id', $invoiceId)
                    ->exists();

                if ($recordExists) {
                    $submittedIds[] = $amountId;
                }
            }
        }

        $idsToDelete = array_diff($existingIds, $submittedIds);
        if (!empty($idsToDelete)) {
            CompanyInvoiceAmountDetails::whereIn('id', $idsToDelete)->delete();
        }

        foreach ($data['rate_type'] as $key => $rateType) {
            if (
                empty($data['hsn_sac_description'][$key]) &&
                empty($data['rate_with_gst'][$key]) &&
                empty($data['rate_without_gst'][$key]) &&
                empty($data['discount'][$key]) &&
                empty($data['quantity'][$key]) &&
                empty($rateType)
            ) {
                continue;
            }

            if (!in_array($rateType, ['with_gst', 'without_gst'])) {
                continue;
            }

            $parts = explode(' - ', $data['hsn_sac_description'][$key] ?? '');
            $hsnCode = $parts[0] ?? null;
            $description = $parts[1] ?? null;

            $amountData = [
                'company_invoice_id'   => $invoiceId,
                'hsn_sac_code'         => $hsnCode,
                'hsn_sac_description'  => $description,
                'rate_with_gst'        => $rateType === 'with_gst' ? ($data['rate_with_gst'][$key] ?? 0) : null,
                'rate_without_gst'     => $rateType === 'without_gst' ? ($data['rate_without_gst'][$key] ?? 0) : null,
                'discount'             => $data['discount'][$key] ?? 0,
                'quantity'             => $data['quantity'][$key] ?? 0,
            ];


            if (!empty($data['amount_ids'][$key]) && is_numeric($data['amount_ids'][$key])) {
                $record = CompanyInvoiceAmountDetails::where('id', $data['amount_ids'][$key])
                    ->where('company_invoice_id', $invoiceId)
                    ->first();

                if ($record) {
                    $record->update($amountData);
                }
            } else {
                CompanyInvoiceAmountDetails::create($amountData);
            }
        }
    }

    public function deleteInvoiceAmountDetail($id)
    {
        $invoiceAmountDetail = CompanyInvoiceAmountDetails::find($id);
        if (!$invoiceAmountDetail) {
            return ['error' => 'Record not found.'];
        }
        $invoiceAmountDetail->delete();
        return ['success' => 'Record deleted successfully.'];
    }
}
