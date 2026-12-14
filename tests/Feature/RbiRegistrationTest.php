<?php

namespace Tests\Feature;

use App\Mail\RbiRegistrationConfirmation;
use App\Models\RbiDocumentUpload;
use App\Models\RbiParticipant;
use App\Models\RbiPayment;
use App\Models\TrainingSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RbiRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected TrainingSchedule $schedule;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true], 200),
        ]);

        $this->schedule = TrainingSchedule::create([
            'name' => 'RBI Batch 1 - Januari 2027',
            'start_date' => '2027-01-18',
            'end_date' => '2027-01-21',
            'location' => 'Samarinda',
            'type' => 'rbi',
            'price' => 4000000,
            'max_participants' => 25,
            'is_active' => true,
        ]);
    }

    private function validParticipantData(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Andi Pratama',
            'email' => 'andi.rbi@example.com',
            'phone' => '81234567890',
            'birth_place' => 'Balikpapan',
            'birth_date' => '1998-05-10',
            'gender' => 'L',
            'domisili_kota' => 'Samarinda',
            'education' => 'SMA/SMK',
            'training_schedule_id' => $this->schedule->id,
            'work_experience_years' => 4,
            'company_name' => 'PT Industri Maju',
            'information_source' => 'Instagram',
            'agreement_checkbox' => '1',
            'g-recaptcha-response' => 'dummy-token',
        ], $overrides);
    }

    public function test_halaman_utama_menampilkan_card_dan_tombol_daftar_rbi(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Risk Based Inspection');
        $response->assertSee('Daftar RBI');
        $response->assertSee(route('rbi.form'), false);
    }

    public function test_halaman_form_rbi_dapat_diakses_dan_menampilkan_jadwal_aktif(): void
    {
        $response = $this->get(route('rbi.form'));

        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Pelatihan Risk Based Inspection');
        $response->assertSee('RBI Batch 1 - Januari 2027');
        $response->assertDontSee('Rincian Pelatihan Risk Based Inspection');
    }

    public function test_halaman_kemnaker_dan_bnsp_menampilkan_sumber_informasi_baru(): void
    {
        foreach (['ak3u.kemnaker', 'ak3u.bnsp'] as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertStatus(200);
            $response->assertSee('Rekomendasi teman/rekan kerja');
            $response->assertSee('Alumni Sinarta');
            $response->assertSee('Perusahaan/HRD/Atasan');
            $response->assertSee('Kampus/BEM/Organisasi');
            $response->assertSee('Brosur (Offline)');
            $response->assertSee('Reklame/Baliho/Spanduk');
            $response->assertSee('Whatsapp');
        }
    }

    public function test_berhasil_daftar_rbi_membuat_payment_dp_dan_mengirim_email(): void
    {
        $response = $this->post(route('rbi.store'), $this->validParticipantData());

        $response->assertRedirect(route('rbi.success'));
        $response->assertSessionHas('success');

        $participant = RbiParticipant::where('email', 'andi.rbi@example.com')->first();
        $this->assertNotNull($participant);
        $this->assertStringStartsWith('RBI-', $participant->registration_number);
        $this->assertEquals('pending', $participant->status);
        $this->assertEquals($this->schedule->id, $participant->training_schedule_id);

        $this->assertDatabaseHas('rbi_payments', [
            'rbi_participant_id' => $participant->id,
            'payment_type' => 'dp',
            'amount' => 1000000,
            'remaining_amount' => 3000000,
            'status' => 'pending',
        ]);

        Mail::assertSent(RbiRegistrationConfirmation::class, function ($mail) use ($participant) {
            return $mail->hasTo($participant->email);
        });
    }

    public function test_validasi_menolak_usia_dibawah_18_tahun_dan_pengalaman_kurang_dari_3_tahun(): void
    {
        $response = $this->post(route('rbi.store'), $this->validParticipantData([
            'birth_date' => now()->subYears(16)->format('Y-m-d'),
            'work_experience_years' => 2,
        ]));

        $response->assertSessionHasErrors(['birth_date', 'work_experience_years']);
        $this->assertDatabaseCount('rbi_participants', 0);
    }

    public function test_halaman_upload_berkas_terkunci_sebelum_dp_dibayar(): void
    {
        $participant = RbiParticipant::create($this->validParticipantData());

        $response = $this->get(route('rbi.documents.show', $participant->id));

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('error');
    }

    public function test_peserta_dapat_upload_semua_berkas_setelah_status_dp_paid(): void
    {
        $participant = RbiParticipant::create($this->validParticipantData([
            'status' => 'dp_paid',
        ]));

        $showResponse = $this->get(route('rbi.documents.show', $participant->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Upload Berkas Risk Based Inspection');

        $files = [
            'ktp_number' => '6401011234567890',
            'diploma_number' => 'IJZ-2018-001',
            'scan_ktp' => UploadedFile::fake()->create('ktp.pdf', 500, 'application/pdf'),
            'cv_file' => UploadedFile::fake()->create('cv.pdf', 500, 'application/pdf'),
            'photo_file' => UploadedFile::fake()->createWithContent(
                'foto-4x6.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
            ),
            'scan_diploma' => UploadedFile::fake()->create('ijazah.pdf', 500, 'application/pdf'),
            'integrity_pact' => UploadedFile::fake()->create('pakta-integritas.pdf', 500, 'application/pdf'),
            'health_certificate' => UploadedFile::fake()->create('surat-sehat.pdf', 500, 'application/pdf'),
            'work_experience_letter' => UploadedFile::fake()->create('pengalaman-kerja.pdf', 500, 'application/pdf'),
            'g-recaptcha-response' => 'dummy-token',
        ];

        $uploadResponse = $this->post(route('rbi.documents.store', $participant->id), $files);

        $uploadResponse->assertRedirect();
        $uploadResponse->assertSessionHas('success');

        $upload = RbiDocumentUpload::where('rbi_participant_id', $participant->id)->first();
        $this->assertNotNull($upload);
        $this->assertEquals('6401011234567890', $upload->ktp_number);

        Storage::disk('public')->assertExists($upload->scan_ktp);
        Storage::disk('public')->assertExists($upload->cv_file);
        Storage::disk('public')->assertExists($upload->photo_file);
        Storage::disk('public')->assertExists($upload->scan_diploma);
        Storage::disk('public')->assertExists($upload->integrity_pact);
        Storage::disk('public')->assertExists($upload->health_certificate);
        Storage::disk('public')->assertExists($upload->work_experience_letter);
    }
}
