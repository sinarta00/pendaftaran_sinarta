<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRbiDocumentRequest;
use App\Models\RbiDocumentUpload;
use App\Models\RbiParticipant;

class RbiDocumentController extends Controller
{
    public function show(RbiParticipant $participant)
    {
        if (!in_array($participant->status, ['dp_paid', 'full_paid'])) {
            return redirect()->route('home')
                ->with('error', 'Silakan selesaikan pembayaran DP terlebih dahulu.');
        }

        $existingDocuments = RbiDocumentUpload::where('rbi_participant_id', $participant->id)->first();

        return view('documents.rbi-upload', compact('participant', 'existingDocuments'));
    }

    public function store(StoreRbiDocumentRequest $request, RbiParticipant $participant)
    {
        if (!in_array($participant->status, ['dp_paid', 'full_paid'])) {
            return redirect()->route('home')
                ->with('error', 'Silakan selesaikan pembayaran DP terlebih dahulu.');
        }

        $documentData = ['rbi_participant_id' => $participant->id];

        foreach ($request->allFiles() as $key => $file) {
            $path = $file->store('rbi_documents/' . $participant->registration_number, 'public');
            $documentData[$key] = $path;
        }

        $documentData['ktp_number'] = $request->ktp_number;
        $documentData['diploma_number'] = $request->diploma_number;

        RbiDocumentUpload::updateOrCreate(
            ['rbi_participant_id' => $participant->id],
            $documentData
        );

        return redirect()->back()->with('success', 'Seluruh berkas persyaratan Risk Based Inspection berhasil diupload!');
    }
}
