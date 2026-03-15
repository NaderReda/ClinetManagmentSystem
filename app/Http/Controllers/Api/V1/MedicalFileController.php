<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\MedicalFile;
use App\Http\Requests\Api\V1\UploadMedicalFileRequest;
use App\Http\Resources\Api\V1\MedicalFileResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MedicalFileController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // Get api/v1/medical_files?patient_id=1
    public function index(Request $request): JsonResponse
    {
        $files= MedicalFile::with(['patient','uploader'])
        ->when($request->patient_id,fn($q)=>$q->where('patient_id',$request->patient_id))
        ->when($request->category,fn($q)=>$q->where('category',$request->category))
        ->latest()->paginate(20);
        return MedicalFileResource::collection($files)->response();
    }

    /**
     * Store a newly created resource in storage.
     */

    // Post /api/v1/medical_files
    // رفع ملف جديد
    public function store(UploadMedicalFileRequest $request): JsonResponse
    {
        $file = $request->file('file');
        // save the file in storage--app--public--medical_files
        $path = $file->store('medicai_files','public');
        $medicaFile = MedicalFile::create([
            'patient_id'   => $request->patient_id,
            'uploaded_by'  => auth()->id(),
            'file_name'    => $file->getClientOriginalName(),
            'file_path'    => $path,
            'file_type'    => $file->getClientMimeType(),
            'file_size'    => $file->getSize(),
            'category'     => $request->category,
            'notes'        => $request->notes,
        ]);
        return (new MedicalFileResource($medicaFile->load('uploader')))->respnse()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */

    // Delete /api/v1/medical-files/{medicalFile}
    public function destroy(MedicalFile $medicalFile): JsonResponse
    {
        //delete the file from storage
        Storage::disk('public')->delete($medicalFile->file_path);
        $medicalFile->delete();
        return response()->json([
            'status' => true,
            'message' => 'File deleted'
        ]);
    }
}
