{{-- resources/views/documents/rbi-upload.blade.php --}}
@extends('layouts.form-layout')

@section('form-title', 'Upload Berkas Risk Based Inspection')
@section('form-description', 'Tahap 2: Upload dokumen persyaratan pelatihan Risk Based Inspection')

@section('form-content')
<div class="alert alert-info mb-4" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
    <strong>Nomor Registrasi:</strong> {{ $participant->registration_number }}<br>
    <strong>Nama:</strong> {{ $participant->full_name }}<br>
    <strong>Pendidikan:</strong> {{ $participant->education }}<br>
    <strong>Pengalaman Kerja:</strong> {{ $participant->work_experience_years }} Tahun<br>
    <strong>Jadwal Pelatihan:</strong>
    @if($participant->trainingSchedule)
        {{ $participant->trainingSchedule->name }}
        ({{ $participant->trainingSchedule->start_date->format('d/m/Y') }} - {{ $participant->trainingSchedule->end_date->format('d/m/Y') }})
        @if($participant->trainingSchedule->price)
            — Rp {{ number_format($participant->trainingSchedule->price, 0, ',', '.') }}
        @endif
    @else
        18 - 21 Januari 2027 (Rp 4.000.000)
    @endif
</div>

<div class="alert alert-warning mb-4" style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
    <strong>⚠️ Berkas yang Wajib Diunggah:</strong>
    <ul style="margin: 10px 0 0 0; padding-left: 20px;">
        <li>KTP</li>
        <li>CV (Format PDF)</li>
        <li>Photo 4x6 background merah (file foto JPG/PNG; fisik disiapkan 3 lembar saat pelatihan)</li>
        <li>Ijazah minimal SMA/SMK Sederajat</li>
        <li>Pakta Integritas</li>
        <li>Surat Keterangan Sehat</li>
        <li>Surat Pengalaman Kerja minimal 3 Tahun di bidang mesin-mesin industri</li>
    </ul>
</div>

@if(session('success'))
    <div class="alert alert-success" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('rbi.documents.store', $participant->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Nomor KTP -->
    <div class="form-group">
        <label class="form-label">Nomor KTP <span class="required">*</span></label>
        <div class="input-wrapper">
            <input type="text" name="ktp_number" class="form-input"
                   placeholder="Masukkan nomor KTP (16 digit)"
                   value="{{ old('ktp_number', $existingDocuments->ktp_number ?? '') }}"
                   required maxlength="16" pattern="[0-9]{16}">
        </div>
        @error('ktp_number')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    <!-- Nomor Ijazah -->
    <div class="form-group">
        <label class="form-label">Nomor Ijazah <span class="required">*</span></label>
        <div class="input-wrapper">
            <input type="text" name="diploma_number" class="form-input"
                   placeholder="Masukkan nomor ijazah"
                   value="{{ old('diploma_number', $existingDocuments->diploma_number ?? '') }}"
                   required>
        </div>
        @error('diploma_number')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    <!-- KTP -->
    <div class="form-group">
        <label class="form-label">Scan / Foto KTP <span class="required">*</span></label>
        <input type="file" name="scan_ktp" class="form-input" accept=".pdf,.jpg,.jpeg,.png" required>
        <small class="help-text">Format: PDF, JPG, PNG. Max: 2MB</small>
        @if($existingDocuments && $existingDocuments->scan_ktp)
            <small class="text-success" style="display: block; color: #059669;">✓ File sudah diupload</small>
        @endif
        @error('scan_ktp')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    <!-- CV -->
    <div class="form-group">
        <label class="form-label">CV (Curriculum Vitae) <span class="required">*</span></label>
        <input type="file" name="cv_file" class="form-input" accept=".pdf" required>
        <small class="help-text">Format: PDF. Max: 2MB</small>
        @if($existingDocuments && $existingDocuments->cv_file)
            <small class="text-success" style="display: block; color: #059669;">✓ File sudah diupload</small>
        @endif
        @error('cv_file')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    <!-- Photo 4x6 bg merah -->
    <div class="form-group">
        <label class="form-label">Photo 4x6 Background Merah (3 Lembar) <span class="required">*</span></label>
        <input type="file" name="photo_file" class="form-input" accept=".jpg,.jpeg,.png" required>
        <small class="help-text">Format: JPG, PNG. Max: 2MB (Harap membawa 3 lembar foto fisik 4x6 bg. merah saat pelaksanaan)</small>
        @if($existingDocuments && $existingDocuments->photo_file)
            <small class="text-success" style="display: block; color: #059669;">✓ File sudah diupload</small>
        @endif
        @error('photo_file')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    <!-- Ijazah min SMA/SMK -->
    <div class="form-group">
        <label class="form-label">Ijazah Minimal SMA/SMK Sederajat <span class="required">*</span></label>
        <input type="file" name="scan_diploma" class="form-input" accept=".pdf,.jpg,.jpeg,.png" required>
        <small class="help-text">Format: PDF, JPG, PNG. Max: 2MB</small>
        @if($existingDocuments && $existingDocuments->scan_diploma)
            <small class="text-success" style="display: block; color: #059669;">✓ File sudah diupload</small>
        @endif
        @error('scan_diploma')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    <!-- Pakta Integritas -->
    <div class="form-group">
        <label class="form-label">Pakta Integritas <span class="required">*</span></label>
        <input type="file" name="integrity_pact" class="form-input" accept=".pdf,.jpg,.jpeg,.png" required>
        <small class="help-text">Format: PDF, JPG, PNG. Max: 2MB</small>
        @if($existingDocuments && $existingDocuments->integrity_pact)
            <small class="text-success" style="display: block; color: #059669;">✓ File sudah diupload</small>
        @endif
        @error('integrity_pact')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    <!-- Surat Keterangan Sehat -->
    <div class="form-group">
        <label class="form-label">Surat Keterangan Sehat <span class="required">*</span></label>
        <input type="file" name="health_certificate" class="form-input" accept=".pdf,.jpg,.jpeg,.png" required>
        <small class="help-text">Format: PDF, JPG, PNG. Max: 2MB</small>
        @if($existingDocuments && $existingDocuments->health_certificate)
            <small class="text-success" style="display: block; color: #059669;">✓ File sudah diupload</small>
        @endif
        @error('health_certificate')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    <!-- Surat Pengalaman Kerja min. 3 Tahun -->
    <div class="form-group">
        <label class="form-label">Surat Pengalaman Kerja Minimal 3 Tahun <span class="required">*</span></label>
        <input type="file" name="work_experience_letter" class="form-input" accept=".pdf,.jpg,.jpeg,.png" required>
        <small class="help-text">Minimal 3 tahun di bidang mesin-mesin industri. Format: PDF, JPG, PNG. Max: 2MB</small>
        @if($existingDocuments && $existingDocuments->work_experience_letter)
            <small class="text-success" style="display: block; color: #059669;">✓ File sudah diupload</small>
        @endif
        @error('work_experience_letter')
            <small class="error-text">{{ $message }}</small>
        @enderror
    </div>

    <!-- reCAPTCHA -->
    <div class="form-group" style="margin: 2rem 0;">
        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" style="display: flex; justify-content: center;"></div>
        @error('g-recaptcha-response')
            <small class="error-text" style="text-align: center; display: block; margin-top: 0.5rem;">{{ $message }}</small>
        @enderror
    </div>

    <button type="submit" class="btn-submit">
        <span class="btn-text">Upload Berkas</span>
        <span class="btn-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
        </span>
    </button>
</form>
@endsection
