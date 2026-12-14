<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pendaftaran Risk Based Inspection</title>
</head>
<body style="margin: 0; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; color: #2c3e50;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <div style="background: #820000; padding: 30px; text-align: center; color: white;">
            <div style="background: white; display: inline-block; padding: 12px 24px; border-radius: 8px; margin-bottom: 20px;">
                <div style="font-size: 18px; font-weight: 700; color: #820000; letter-spacing: 1px;">SINARTA MJS</div>
            </div>
            <div style="font-size: 24px; font-weight: 700; margin-bottom: 8px; color: #ffd700;">
                Konfirmasi Pendaftaran
            </div>
            <div style="font-size: 16px; opacity: 0.9; font-weight: 300;">
                Pelatihan Risk Based Inspection (RBI)
            </div>
        </div>

        <div style="padding: 40px 30px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <h1 style="font-size: 28px; color: #2c3e50; margin: 0; font-weight: 600;">
                    Hi, <span style="color: #820000;">{{ $participant->full_name }}!</span>
                </h1>
            </div>

            <div style="background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%); padding: 25px; border-radius: 12px; margin-bottom: 30px; border-left: 4px solid #820000;">
                <p style="margin: 0; font-size: 16px; line-height: 1.6; color: #4a5568;">
                    Terima kasih telah mendaftar Program Pelatihan Risk Based Inspection bersama Sinarta MJS.
                </p>
            </div>

            <div style="background: #f8fafc; border-radius: 12px; padding: 25px; margin-bottom: 30px; border: 1px solid #e2e8f0;">
                <h3 style="margin: 0 0 20px 0; color: #820000; font-size: 18px; font-weight: 600;">Detail Pendaftaran</h3>

                <div style="margin-bottom: 14px;">
                    <div style="font-size: 12px; color: #64748b;">Nomor Registrasi</div>
                    <div style="font-weight: 600; font-size: 14px; color: #2c3e50;">{{ $participant->registration_number }}</div>
                </div>
                <div style="margin-bottom: 14px;">
                    <div style="font-size: 12px; color: #64748b;">Nama Lengkap</div>
                    <div style="font-weight: 600; font-size: 14px; color: #2c3e50;">{{ $participant->full_name }}</div>
                </div>
                <div style="margin-bottom: 14px;">
                    <div style="font-size: 12px; color: #64748b;">Email</div>
                    <div style="font-weight: 600; font-size: 14px; color: #2c3e50;">{{ $participant->email }}</div>
                </div>
                <div style="margin-bottom: 14px;">
                    <div style="font-size: 12px; color: #64748b;">Jadwal Pelatihan</div>
                    <div style="font-weight: 600; font-size: 14px; color: #2c3e50;">
                        @if($participant->trainingSchedule)
                            {{ $participant->trainingSchedule->name }}
                            ({{ $participant->trainingSchedule->start_date->format('d/m/Y') }} - {{ $participant->trainingSchedule->end_date->format('d/m/Y') }})
                        @else
                            Sesuai jadwal yang dipilih
                        @endif
                    </div>
                </div>
                <div>
                    <div style="font-size: 12px; color: #64748b;">Total Biaya Pelatihan</div>
                    <div style="font-weight: 700; font-size: 15px; color: #820000;">Rp {{ number_format($participant->price, 0, ',', '.') }}</div>
                </div>
            </div>

            <div style="background: #dbeafe; padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid #3b82f6;">
                <h3 style="margin-top: 0; color: #1e40af;">Langkah Selanjutnya:</h3>
                <ol style="color: #1e40af; padding-left: 18px; margin-bottom: 0;">
                    <li>Lakukan pembayaran DP sebesar <strong>Rp 1.000.000</strong></li>
                    <li>Konfirmasi pembayaran ke admin via WhatsApp (+62 813-5181-3731)</li>
                    <li>Setelah DP dikonfirmasi oleh admin, Anda akan menerima email berisi <strong>link untuk mengunggah berkas persyaratan</strong>.</li>
                </ol>
            </div>
        </div>
    </div>
</body>
</html>
