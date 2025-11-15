<?php

namespace Document\Repositories;

use Document\Interfaces\DocumentInterface;
use Users\Models\UserInactiveDocumentsDetails;
use Users\Models\User;
use Document\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DocumentRepository implements DocumentInterface
{
    protected $document;

    public function __construct(Document $document)
    {
        $this->document = $document;
    }

    public function getAll($request)
    {
        $inactiveDocuments = UserInactiveDocumentsDetails::leftJoin('users', 'user_documents_details.user_id', '=', 'users.id')
            ->leftJoin('document_categories', 'user_documents_details.category_id', '=', 'document_categories.id')
            ->select(
                'user_documents_details.id',
                'user_documents_details.document_name',
                'user_documents_details.upload_file as file',
                'user_documents_details.description',
                'user_documents_details.created_by',
                DB::raw('COALESCE(document_categories.category_name, user_documents_details.other_category) as category'),
                DB::raw('CONCAT(users.first_name, " ", COALESCE(users.last_name, "")) as user_name')
            );

        if ($request->has('user_id')) {
            $inactiveDocuments->where('user_documents_details.user_id', $request->input('user_id'));
        }

        if ($request->filled('username')) {
            $inactiveDocuments->where('user_documents_details.user_id', $request->input('username'));
        }

        if ($request->filled('status')) {
            $inactiveDocuments->where('users.status', $request->input('status'));
        }


        searchColumn($request->input('columns'), $inactiveDocuments, ['category', 'file']);
        orderColumn($request, $inactiveDocuments, 'user_documents_details.id');

        return $inactiveDocuments;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('file', function ($data) {
                return '<a href="' . route('inactive-documents.download', $data->id) . '">' . basename($data->file) . '</a>';
            })
            ->addColumn('action', function ($data) {
                $button = '';
                if (Auth::user()->can('delete document')) {
                    $button .= '<button type="button" class="deleteDocumentEntry btn" title="Delete" data-documentid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                }
                if (Auth::user()->can('read document')) {
                    $button .= '<button type="button" class="viewDocumentEntry btn" title="View" data-documentid="' . $data->id . '"><i class="fa fa-eye"></i></button>';
                }
                if (Auth::user()->can('read document')) {
                    $button .= '<button type="button" class="downloadDocumentEntry btn" title="Download" data-documentid="' . $data->id . '"><i class="fa fa-download"></i></button>';
                }
                return $button;
            })
            ->rawColumns(['file', 'action'])
            ->make(true);
    }

    public function storeDocument($data)
    {
        $document = $this->document::create($data);
        return $document;
    }

    public function getInactiveDocumentById($id)
    {
        return UserInactiveDocumentsDetails::find($id);
    }
}
