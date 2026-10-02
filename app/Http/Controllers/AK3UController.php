<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreParticipantRequest;
use App\Mail\RegistrationConfirmation;
use App\Mail\RegistrationConfirmation2; // 👈 TAMBAH INI
use App\Models\Participant;
use App\Models\Payment;
use App\Models\TrainingSchedule;
use App\Models\ReferralCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AK3UController extends Controller
{
    public function showKemnakerForm()
    {
        $schedules = TrainingSchedule::where('type', 'kemnaker')
            ->where('is_active', true)
            ->get();
        
        return view('forms.kemnaker', compact('schedules'));
    }

    public function showBNSPForm()
    {
        $schedules = TrainingSchedule::where('type', 'bnsp')
            ->where('is_active', true)
            ->get();
        $referralCodes = ReferralCode::where('is_active', true)->get();
        
        return view('forms.bnsp', compact('schedules', 'referralCodes'));
    }

    public function checkReferral(Request $request)
    {
        $code = strtoupper(trim($request->input('code', '')));
        $scheduleId = $request->input('training_schedule_id');

        if (empty($code)) {
            return response()->json(['valid' => false, 'message' => 'Kode referral tidak boleh kosong.'], 400);
        }

        $referral = ReferralCode::where('code', $code)->where('is_active', true)->first();

        if (!$referral) {
            return response()->json(['valid' => false, 'message' => 'Kode referral tidak valid atau sudah tidak aktif.']);
        }

        $discountText = '';
        $discountAmount = 0;

        if ($scheduleId && ($schedule = TrainingSchedule::find($scheduleId))) {
            $discountAmount = $referral->calculateDiscount((float)$schedule->price);
            $discountText = 'Rp ' . number_format($discountAmount, 0, ',', '.');
        } else {
            if ($referral->discount_amount > 0) {
                $discountText = 'Rp ' . number_format($referral->discount_amount, 0, ',', '.');
            } elseif ($referral->discount_percentage > 0) {
                $discountText = $referral->discount_percentage . '%';
            } else {
                $discountText = 'Potongan khusus';
            }
        }

        return response()->json([
            'valid' => true,
            'code' => $referral->code,
            'owner_name' => $referral->owner_name,
            'discount_amount' => $discountAmount,
            'discount_text' => $discountText,
            'message' => 'Kode referral valid! Anda berhak mendapatkan potongan harga ' . $discountText . '.'
        ]);
    }

    public function store(StoreParticipantRequest $request)
    {
        $data = $request->validated();

        if ($data['type'] === 'bnsp' && !isset($data['participant_category'])) {
            $data['participant_category'] = 'personal';
            $data['golongan_darah'] = null;
        }

        try {
            $participant = DB::transaction(function () use ($data, $request) {
                $schedule = TrainingSchedule::findOrFail($request->training_schedule_id);

                // Process referral code if provided
                if (!empty($data['referral_code'])) {
                    $referral = ReferralCode::where('code', strtoupper(trim($data['referral_code'])))
                        ->where('is_active', true)
                        ->first();

                    if ($referral) {
                        $data['referral_code_id'] = $referral->id;
                        $data['discount_amount'] = $referral->calculateDiscount((float)$schedule->price);
                        $data['commission_amount'] = $referral->calculateCommission((float)$schedule->price);
                    }
                }

                $participant = Participant::create($data);

                if ($participant->participant_category === 'personal') {
                    $netPrice = max(0, $schedule->price - ($participant->discount_amount ?? 0));
                    $dpAmount = min(1000000, $netPrice);
                    $remainingAmount = max(0, $netPrice - $dpAmount);

                    Payment::create([
                        'participant_id' => $participant->id,
                        'payment_type' => 'dp',
                        'amount' => $dpAmount,
                        'remaining_amount' => $remainingAmount,
                        'status' => 'pending',
                    ]);
                }

                return $participant;
            });

            // Kirim email SETELAH transaksi DB sukses & di luar transaction
            if ($participant->type === 'kemnaker' && $participant->participant_category === 'company') {
                Mail::to($participant->email)->send(new RegistrationConfirmation2($participant));
            } else {
                Mail::to($participant->email)->send(new RegistrationConfirmation($participant));
            }

            return redirect()->route('registration.success')
                ->with('success', 'Pendaftaran berhasil! Silakan cek email Anda untuk konfirmasi.')
                ->with('participant', $participant);

        } catch (\Throwable $e) {
            Log::error('Registrasi gagal', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data'  => $data,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kendala saat memproses pendaftaran. Silakan coba lagi. Jika Anda menerima email konfirmasi, pendaftaran Anda sudah berhasil.');
        }
    }

    public function success()
    {
        return view('registration-success');
    }
}