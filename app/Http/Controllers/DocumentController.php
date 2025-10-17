<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use App\Models\Domain;
use App\Models\DocumentUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class DocumentController extends Controller
{
   
    public function create()
    {
        return view('admin.documents.create');
    }

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:150',
        'description' => 'nullable|string|max:500',
        'size' => 'required|integer',
        'status' => 'required|string',
        'type' => 'required|boolean',
        'required_document_sample' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048', 
    ]);

    $filePath = null;
    if ($request->hasFile('required_document_sample')) {
        $file = $request->file('required_document_sample');
         $filePath = $file->move(public_path('document_sample'), $file->getClientOriginalName());
    }

    $document = Document::create([
        'title' => $request->title,
        'description' => $request->description,
        'size' => $request->size,
        'status' => $request->status,
        'required' => $request->type,
        'required_document_sample' => 'document_sample/' . $file->getClientOriginalName(),  // Store only the relative path
    ]);

    return redirect()->route('admin.documents.index')->with('success', 'Document added successfully!');
}




public function index()
{
    $documents = Document::all(); 
    return view('admin.documents.index', compact('documents'));
}

public function edit(Document $document)
{
    return view('admin.documents.edit', compact('document'));
}

public function update(Request $request, Document $document)
{
     $request->validate([
        'title' => 'required|string|max:150',
        'description' => 'nullable|string|max:500',
        'size' => 'required|integer',
        'status' => 'required|string',
        'type' => 'required|boolean',
        'required_document_sample' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048', // Validation for file
    ]);

    if ($request->hasFile('required_document_sample')) {
        if ($document->required_document_sample) {
            $oldFilePath = public_path($document->required_document_sample);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }

         $file = $request->file('required_document_sample');
        $filePath = $file->move(public_path('document_sample'), $file->getClientOriginalName());

         $document->required_document_sample = 'document_sample/' . $file->getClientOriginalName();
    }

     $document->title = $request->title;
    $document->description = $request->description;
    $document->size = $request->size;
    $document->status = $request->status;
    $document->required = $request->type;

     $document->save();

    return redirect()->route('admin.documents.index')->with('success', 'Document updated successfully!');
}


public function destroy(Document $document)
{
    if ($document->required_document_sample) {
        $filePath = public_path($document->required_document_sample);

        if (file_exists($filePath)) {
            unlink($filePath); 
        }
    }

    $document->delete();

    return redirect()->route('admin.documents.index')->with('success', 'Document deleted successfully!');
}





// public function uploadDocuments(Request $request)
// {
//     $validated = $request->validate([
//         'documents.*' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240', 
//         'document_ids' => 'required|array',
//         'document_ids.*' => 'exists:documents,id', 
//     ]);

//     foreach ($request->documents as $documentId => $file) {
//         try {
//             if ($file) {
//                 $filename = time() . '_' . $file->getClientOriginalName(); 
//                 $file->move(public_path('document_folder'), $filename);   
//                 $path = 'document_folder/' . $filename;                   

//                 DocumentUpload::create([
//                     'user_id' => Auth::id(), 
//                     'document_id' => $documentId,
//                     'file_path' => $path,
//                 ]);
//             }
//         } catch (\Exception $e) {
//             \Log::error("Upload failed: " . $e->getMessage());
//             return back()->withErrors(['upload_error' => 'Failed to upload file.']);
//         }
//     }

//      User::where('id', Auth::id())->update(['document_status' => 1]); 
     
//      Domain::where('seller_id', Auth::id())->update(['domain_status' => 3]);
//     return redirect()->route('user.documents')->with('success', 'Documents uploaded successfully!');
// }





// public function uploadDocuments(Request $request)
// {
//     $validated = $request->validate([
//         'domain_id' => 'required|string',
//         'documents.*' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
//         'document_ids' => 'required|array',
//         'document_ids.*' => 'exists:documents,id',
//     ]);

//     try {
//         $domainId = Crypt::decrypt($request->domain_id); 
//     } catch (\Exception $e) {
//         abort(403, 'Invalid or tampered domain reference.');
//     }

//     $domain = Domain::where('id', $domainId)
//                     ->where('seller_id', Auth::id())
//                     ->firstOrFail(); 

//     foreach ($request->documents as $documentId => $file) {
//         if ($file) {
//             $filename = time() . '_' . $file->getClientOriginalName();
//             $file->move(public_path('document_folder'), $filename);
//             $path = 'document_folder/' . $filename;

//             DocumentUpload::create([
//                 'user_id'     => Auth::id(),
//                 'domain_id'   => $domainId,
//                 'document_id' => $documentId,
//                 'file_path'   => $path,
//                 'status'      => 0
//             ]);
//         }
//     }

//     Domain::where('id', $domainId)->update(['domain_status' => 3]);


//     return redirect()->route('domain.details')->with('success', 'Documents uploaded securely!');
// }




public function uploadDocuments(Request $request)
{
    $validated = $request->validate([
        'domain_id' => 'required|string',
        'documents.*' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        'document_ids' => 'required|array',
        'document_ids.*' => 'exists:documents,id',
    ]);

    try {
        $domainId = Crypt::decrypt($request->domain_id);
    } catch (\Exception $e) {
        abort(403, 'Invalid or tampered domain reference.');
    }

    $domain = Domain::where('id', $domainId)
                    ->where('seller_id', Auth::id())
                    ->firstOrFail();

    

        foreach ($request->documents as $documentId => $docData) {
            if (!empty($docData['file'])) {
                $file = $docData['file'];
                $userLabel = $docData['label'] ?? 'Untitled';

                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('document_folder'), $filename);
                $path = 'document_folder/' . $filename;

                DocumentUpload::create([
                    'user_id'     => Auth::id(),
                    'domain_id'   => $domainId,
                    'document_id' => $documentId,
                    'file_path'   => $path,
                    'user_label'  => $userLabel,
                    'status'      => 0,
                ]);
            }
        }



    

    $requiredDocumentIds = Document::where('status', 1)->pluck('id')->toArray();

    $uploadedDocumentIds = DocumentUpload::where('domain_id', $domainId)
                                         ->where('user_id', Auth::id())
                                         ->pluck('document_id')
                                         ->unique()
                                         ->toArray();

    $allUploaded = empty(array_diff($requiredDocumentIds, $uploadedDocumentIds));

    if ($allUploaded) {
        Domain::where('id', $domainId)->update(['document_status' => '1']);
    }

    return redirect()->route('domain.details')->with('success', 'Documents uploaded securely!');
}




    public function showDocumentsList()
    {
        $uploads = DocumentUpload::where('user_id', Auth::id())->get();

        $userId = Auth::id();

        $documents = Document::where('status', 1)->get();

        $uploadedDocumentIds = DocumentUpload::where('user_id', $userId)->pluck('document_id')->toArray();

        $pendingDocuments = $documents->filter(function ($doc) use ($uploadedDocumentIds) {
            return !in_array($doc->id, $uploadedDocumentIds);
        });

        $documents= $pendingDocuments;
        return view('user.documents', compact('uploads','documents'));
    }


    public function userdocupdate(Request $request, $id)
{
    $upload = DocumentUpload::findOrFail($id);

    if ($upload->status == 1) {
        return back()->with('error', 'This document is already approved and cannot be updated.');
    }

    $request->validate([
        'document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
    ]);

    // Save new file
    $file = $request->file('document');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('document_folder'), $filename);

    // Update DB record
    $upload->file_path = 'document_folder/' . $filename;
    $upload->save();

    return back()->with('success', 'Document updated successfully!');
}


 public function pending()
    {
        $pendingUploads = DocumentUpload::with(['user', 'document'])
            // ->where('status', 0) 
            ->orderBy('user_id')
            ->get()
            ->groupBy('user_id'); 
        return view('admin.documents.pending', compact('pendingUploads'));
    }

    public function verify(Request $request, $id)
        {
            $request->validate([
                'status' => 'required|in:1,2',
            ]);

            $upload = DocumentUpload::findOrFail($id);
            $upload->status = $request->status;
            $upload->save();

            $message = $request->status == 1 ? 'Document approved successfully.' : 'Document rejected.';

            return redirect()->back()->with('success', $message);
        }



   public function storeNewDocument(Request $request, $uploadId)
{
     $upload = DocumentUpload::findOrFail($uploadId);

    if ($upload->status == 2) {
         $upload->status = 3; 
        $upload->save();
    }

     if ($request->hasFile('document')) {
        $newDocument = $request->file('document')->store('documents', 'public');

        $newUpload = new DocumentUpload();
        $newUpload->user_id = auth()->id(); 
        $newUpload->document_id = $upload->document_id;  
        $newUpload->file_path = $newDocument;
        $newUpload->status = 0; 
        $newUpload->save();
    }

    return redirect()->route('user.documents')->with('success', 'New document uploaded successfully.');
}






// public function reuse(Request $request)
// {
//     try {
//         $domainId = Crypt::decrypt($request->domain_id);

//         $domain = Domain::where('id', $domainId)
//                         ->where('seller_id', Auth::id())
//                         ->firstOrFail();

//         $requiredDocuments = Document::where('status', 1)->pluck('id');

//         $existingUploads = DocumentUpload::where('user_id', Auth::id())
//                                          ->whereIn('document_id', $requiredDocuments)
//                                          ->whereNotIn('domain_id', [$domainId])
//                                          ->get()
//                                          ->keyBy('document_id');

//         foreach ($requiredDocuments as $docId) {
//             if ($existingUploads->has($docId)) {
//                 $prev = $existingUploads[$docId];

//                 DocumentUpload::create([
//                     'user_id'     => Auth::id(),
//                     'domain_id'   => $domain->id,
//                     'document_id' => $docId,
//                     'file_path'   => $prev->file_path,
//                     'status'      => 0,
//                 ]);
//             }
//         }

//         $uploadedDocumentIds = DocumentUpload::where('domain_id', $domainId)
//                                              ->where('user_id', Auth::id())
//                                              ->pluck('document_id')
//                                              ->unique()
//                                              ->toArray();

//         $allUploaded = empty(array_diff($requiredDocuments->toArray(), $uploadedDocumentIds));

//         if ($allUploaded) {
//             $domain->update(['document_status' => '1']);
//         }

//        return redirect()->route('domain.details')->with('success', 'Documents reused successfully!');
//     } catch (\Exception $e) {
//         \Log::error("Document reuse failed: " . $e->getMessage());
//         return redirect()->route('index')->with('error', 'Unable to reuse documents.');
//     }
// }





public function reuse(Request $request)
{
    $validated = $request->validate([
        'domain_id' => 'required',
        'selected_documents' => 'required|array',
    ]);

    try {
        $domainId = Crypt::decrypt($request->domain_id);
        $domain = Domain::where('id', $domainId)
                        ->where('seller_id', Auth::id())
                        ->firstOrFail();

        foreach ($validated['selected_documents'] as $documentId => $uploadId) {
            $existingUpload = DocumentUpload::where('id', $uploadId)
                                            ->where('user_id', Auth::id())
                                            ->first();

            if ($existingUpload) {
                DocumentUpload::create([
                    'user_id'     => Auth::id(),
                    'domain_id'   => $domain->id,
                    'document_id' => $documentId,
                    'file_path'   => $existingUpload->file_path,
                    'user_label'  => $existingUpload->user_label,
                    'status'      => 0,
                ]);
            }
        }

        $required = Document::where('status', 1)->pluck('id')->toArray();
        $uploaded = DocumentUpload::where('domain_id', $domainId)
                                  ->where('user_id', Auth::id())
                                  ->pluck('document_id')
                                  ->unique()
                                  ->toArray();

        if (empty(array_diff($required, $uploaded))) {
            $domain->update(['document_status' => '1']);
        }

        return redirect()->route('domain.details')->with('success', 'Documents reused successfully!');

    } catch (\Exception $e) {
        \Log::error("Reuse failed: " . $e->getMessage());
        return redirect()->back()->with('error', 'Could not reuse documents.');
    }
}




public function uploadOrReuse(Request $request)
{
    $request->validate([
        'domain_id' => 'required|string',
        'documents' => 'required|array',
        'documents.*.file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        'documents.*.label' => 'nullable|string|max:255',
        'documents.*.reuse' => 'nullable|exists:document_uploads,id',
    ]);

    try {
        $domainId = Crypt::decrypt($request->domain_id);
    } catch (\Exception $e) {
        abort(403, 'Invalid or tampered domain reference.');
    }

    $userId = Auth::id();

     $domain = Domain::where('id', $domainId)
        ->where('seller_id', $userId)
        ->firstOrFail();

    foreach ($request->documents as $documentId => $docData) {
        $alreadyUploaded = DocumentUpload::where('user_id', $userId)
            ->where('domain_id', $domainId)
            ->where('document_id', $documentId)
            ->exists();

        if ($alreadyUploaded) {
            continue; 
        }

        if (!empty($docData['reuse'])) {
             $reuseDoc = DocumentUpload::where('id', $docData['reuse'])
                ->where('user_id', $userId)
                ->first();

            if ($reuseDoc) {
                DocumentUpload::create([
                    'user_id'     => $userId,
                    'domain_id'   => $domainId,
                    'document_id' => $documentId,
                    'file_path'   => $reuseDoc->file_path,
                    'user_label'  => $reuseDoc->user_label,
                    'status'      => 0,
                ]);
            }
        } elseif (!empty($docData['file'])) {
            $file = $docData['file'];
            $userLabel = $docData['label'] ?? 'Untitled';

            $existsWithLabel = DocumentUpload::where('user_id', $userId)
                ->where('user_label', $userLabel)
                ->exists();

            if ($existsWithLabel) {
                return back()->withErrors([
                    'documents.' . $documentId . '.label' => 'You have already used this label for another document. Please choose a unique label.',
                ])->withInput();
            }

            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('document_folder'), $filename);
            $path = 'document_folder/' . $filename;

            DocumentUpload::create([
                'user_id'     => $userId,
                'domain_id'   => $domainId,
                'document_id' => $documentId,
                'file_path'   => $path,
                'user_label'  => $userLabel,
                'status'      => 0,
            ]);
        }
    }

    $requiredDocumentIds = Document::where('status', 1)->pluck('id')->toArray();

    $uploadedDocumentIds = DocumentUpload::where('domain_id', $domainId)
        ->where('user_id', $userId)
        ->pluck('document_id')
        ->unique()
        ->toArray();

    $allUploaded = empty(array_diff($requiredDocumentIds, $uploadedDocumentIds));

    if ($allUploaded) {
        Domain::where('id', $domainId)->update(['document_status' => 1]);
    }

    return redirect()->route('domain.details')->with('success', 'Documents submitted successfully.');
}


}
