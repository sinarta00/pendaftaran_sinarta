<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRbiParticipantRequest;
use App\Mail\RbiRegistrationConfirmation;
use App\Models\RbiParticipant;
use App\Models\RbiPayment;
use App\Models\TrainingSchedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class RbiController extends Controller
{
    public function showForm()
    {
        $schedules = TrainingSchedule::where('type', 'rbi')
            ->where('is_active', true)
            ->orderBy('start_date')
            ->get();

        return view('forms.rbi', compact('schedules'));
    }

    public function store(StoreRbiParticipantRequest $request)
    {
        $participant = DB::transaction(function () use ($request) {
            $participant = RbiParticipant::create($request->validated());
            $schedule = TrainingSchedule::findOrFail($request->training_schedule_id);

            $price = (float) ($schedule->price ?? 4000000);
            $dpAmount = min(1000000, $price);
            $remainingAmount = max(0, $price - $dpAmount);

            RbiPayment::create([
                'rbi_participant_id' => $participant->id,
                'payment_type' => 'dp',
                'amount' => $dpAmount,
                'remaining_amount' => $remainingAmount,
                'status' => 'pending',
            ]);

            return $participant;
        });

        Mail::to($participant->email)->send(new RbiRegistrationConfirmation($participant));

        return redirect()->route('rbi.success')
            ->with('success', 'Pendaftaran berhasil! Silakan cek email Anda untuk konfirmasi.')
            ->with('participant', $participant);
    }

    public function success()
    {
        return view('rbi-registration-success');
    }
}
