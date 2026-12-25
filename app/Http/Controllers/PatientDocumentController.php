<?php

namespace App\Http\Controllers;

use App\Models\PatientDocument;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use App\Models\CallCenterEnquiry;
use App\Services\PdfHandlerService;
use Illuminate\Http\File;
class PatientDocumentController extends Controller
{
    
    public function view($id)
    {
        $document = \App\Models\PatientDocument::findOrFail($id);

        // Use the correct path
        $filePath = storage_path('app/private/' . $document->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'File not found: ' . $filePath);
        }

        return response()->file($filePath, [
            'Content-Type' => mime_content_type($filePath),
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'patient_id' => 'nullable|exists:patients,id',
            'email'        => 'nullable|email|max:255',
            'phone'        => 'nullable|digits:10',
            'service_type' => 'nullable|string|in:Lab Test,Medicine,Home Care,In Clinic Appointment',
            'file'      => 'required|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        // Store uploaded file temporarily
        $tempPath = $request->file('file')->store('tmp', 'local'); 
        $tempFullPath = Storage::disk('local')->path($tempPath);

        // Attempt to decrypt if needed, only for PDFs
        $extension = strtolower(pathinfo($tempFullPath, PATHINFO_EXTENSION));
        if ($extension === 'pdf') {
            $decryptedPath = PdfHandlerService::preparePdf($tempFullPath);
        } else {
            $decryptedPath = $tempFullPath;
        }

        // Move the (possibly decrypted) file to the public storage directory
        $finalFileName = basename($decryptedPath);
        $finalPath = 'call-center-enquiries/' . $finalFileName;
        Storage::disk('public')->putFileAs('call-center-enquiries', new File($decryptedPath), $finalFileName);

        // Cleanup temporary files
        @unlink($tempFullPath);
        if ($decryptedPath !== $tempFullPath) {
            @unlink($decryptedPath);
        }

        // Save DB record with the final public path
        CallCenterEnquiry::create([
            'name'       => $request->name,
            'file_path'  => $finalPath,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'message'    => $request->service_type,
            'source_form'=> 'Prescription From',
            'remark'     => null,
            'partner'    => null,
        ]);

        return back()->with('success', 'Prescription uploaded successfully!');
    }

}
