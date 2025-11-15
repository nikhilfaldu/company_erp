<?php

namespace Document\Http\Controllers;

use App\Http\Controllers\Controller;
use Document\Http\Requests\CreateDocumentRequest;
use Document\Repositories\DocumentRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Users\Repositories\UserRepository;

class DocumentController extends Controller
{
    protected $documentRepository;
    protected $userRepository;

    public function __construct(DocumentRepository $documentRepository, UserRepository $userRepository)
    {
        $this->middleware('permission:read document', ['only' => ['index', 'downloadInactiveDocument', 'viewInactiveDocument']]);
        $this->middleware('permission:create document', ['only' => ['create', 'store']]);
        $this->middleware('permission:delete document', ['only' => ['destroyInactiveDocument']]);
        
        $this->documentRepository = $documentRepository;
        $this->userRepository = $userRepository;
    }

    public function index(Request $request)
    {
        $users = $this->userRepository->getUserListAll();

        if (request()->ajax()) {
            $list = $this->documentRepository->getAll($request);
            return $this->documentRepository->getDatatable($list);
        }
        return view('Document::index', compact('users'));
    }

    public function create(Request $request)
    {
        $userId = $request->input('user_id'); // Safely get student_id, can be null
        return view('Document::create', compact('userId'));
    }

    public function store(CreateDocumentRequest $request)
    {
        $validated = $request->validated();

        // Handle file upload
        if ($request->hasFile('upload_file') && $request->file('upload_file')->isValid()) {
            $file = $request->file('upload_file');
            $fileName = time() . '_' . $file->getClientOriginalName(); // use timestamp to avoid conflicts
            $file->storeAs('public/Documents', $fileName);
            $path = 'storage/Documents/' . $fileName;

            
            // Determine whether "Others" category is selected
            $otherCategoryId = \DB::table('document_categories')
                ->where('category_name', 'Others')
                ->value('id');

            $data = [
                'document_name'   => $validated['document_name'],
                'upload_file'     => $path,
                'category_id'     => $validated['category_id'],
                'other_category'  => ($validated['category_id'] == $otherCategoryId) ? $validated['other_category'] : null,
                'description'     => $validated['description'] ?? null,
                'user_id'         => $validated['user_id'],
                'created_by'      => Auth::user()->first_name . ' ' . Auth::user()->last_name,
            ];

            $this->documentRepository->storeDocument($data);

            return response()->json(['success' => 'Document added successfully!']);
        }

        return response()->json(['error' => 'Invalid or missing file.'], 422);
    }


    public function downloadInactiveDocument($id)
    {
        $document = $this->documentRepository->getInactiveDocumentById($id);
        if (!$document) {
            return response()->json(['error' => 'Inactive document not found.'], 404);
        }

        $pathToFile = public_path($document->upload_file);
        if (!file_exists($pathToFile)) {
            return response()->json(['error' => 'File not found.'], 404);
        }

        return response()->download($pathToFile);
    }

    public function viewInactiveDocument($id)
    {
        $document = $this->documentRepository->getInactiveDocumentById($id);
        if (!$document) {
            return response()->json(['error' => 'Inactive document not found.'], 404);
        }

        $pathToFile = public_path($document->upload_file);
        if (!file_exists($pathToFile)) {
            return response()->json(['error' => 'File not found.'], 404);
        }

        $mimeType = mime_content_type($pathToFile);
        return response()->file($pathToFile, ['Content-Type' => $mimeType]);
    }

    public function destroyInactiveDocument($id)
    {
        $document = $this->documentRepository->getInactiveDocumentById($id);
        if (!$document) {
            return response()->json(['error' => 'Inactive document not found.'], 404);
        }

        if (file_exists(public_path($document->upload_file))) {
            unlink(public_path($document->upload_file));
        }
        $document->delete();

        return response()->json(['success' => 'Inactive document deleted successfully!!']);
    }
}
