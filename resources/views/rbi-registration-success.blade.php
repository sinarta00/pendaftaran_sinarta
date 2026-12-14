{{-- resources/views/rbi-registration-success.blade.php --}}
@extends('layouts.form-layout')

@section('form-title', 'Pendaftaran Berhasil!')

@section('form-content')
<div style="text-align: center; padding: 40px 20px;">
    <div style="font-size: 80px; margin-bottom: 20px;">✅</div>

    <h2 style="color: #059669; margin-bottom: 20px;">Pendaftaran Risk Based Inspection Berhasil!</h2>

    @if(session('participant'))
        <div style="background: #f3f4f6; padding: 20px; border-radius: 8px; margin: 30px 0; text-align: left;">
            <h3 style="margin-top: 0;">Detail Pendaftaran:</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 6px 0;"><strong>Nomor Registrasi:</strong></td>
                    <td style="padding: 6px 0;">{{ session('participant')->registration_number }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;"><strong>Nama:</strong></td>
                    <td style="padding: 6px 0;">{{ session('participant')->full_name }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;"><strong>Email:</strong></td>
                    <td style="padding: 6px 0;">{{ session('participant')->email }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;"><strong>Jadwal Pelatihan:</strong></td>
                    <td style="padding: 6px 0;">
                        @if(session('participant')->trainingSchedule)
                            {{ session('participant')->trainingSchedule->name }}
                            ({{ session('participant')->trainingSchedule->start_date->format('d/m/Y') }} - {{ session('participant')->trainingSchedule->end_date->format('d/m/Y') }})
                        @else
                            18 - 21 Januari 2027
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;"><strong>Biaya Pelatihan:</strong></td>
                    <td style="padding: 6px 0;">
                        @if(session('participant')->trainingSchedule && session('participant')->trainingSchedule->price)
                            Rp {{ number_format(session('participant')->trainingSchedule->price, 0, ',', '.') }}
                        @else
                            Rp 4.000.000
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div style="background: #dbeafe; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #3b82f6; text-align: left;">
            <h3 style="margin-top: 0; color: #1e40af;">Langkah Selanjutnya:</h3>
            <ol style="color: #1e40af; margin-bottom: 0; padding-left: 20px;">
                <li>Cek email Anda untuk konfirmasi pendaftaran</li>
                <li>Lakukan pembayaran DP sebesar <strong>Rp 1.000.000</strong></li>
                <li>Konfirmasi pembayaran ke admin via WhatsApp (+62 813-5181-3731)</li>
                <li>Setelah DP dikonfirmasi, Anda akan menerima email dengan link upload berkas persyaratan</li>
            </ol>
        </div>

        <div style="margin-top: 30px;">
            <a href="{{ route('home') }}" style="display: inline-block; background: #820000; color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                Kembali ke Beranda
            </a>
        </div>
    @else
        <div style="margin-top: 30px;">
            <a href="{{ route('home') }}" style="display: inline-block; background: #820000; color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                Kembali ke Beranda
            </a>
        </div>
    @endif
</div>
@endsection
