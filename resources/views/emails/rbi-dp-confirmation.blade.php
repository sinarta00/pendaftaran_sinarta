<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Konfirmasi Pembayaran DP - Risk Based Inspection</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #059669; text-align: center;">Pembayaran DP Terkonfirmasi</h1>

        <p>Halo <strong>{{ $participant->full_name }}</strong>,</p>
        <p>Pembayaran DP Anda untuk pelatihan Risk Based Inspection telah dikonfirmasi oleh admin kami.</p>

        <div style="background-color: #f3f4f6; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h3 style="margin-top: 0;">Detail Pembayaran:</h3>
            <table style="width: 100%;">
                <tr>
                    <td><strong>Nomor Registrasi:</strong></td>
                    <td>{{ $participant->registration_number }}</td>
                </tr>
                <tr>
                    <td><strong>Nomor Invoice:</strong></td>
                    <td>{{ $payment->invoice_number }}</td>
                </tr>
                <tr>
                    <td><strong>Tanggal Pembayaran:</strong></td>
                    <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td><strong>Jumlah DP:</strong></td>
                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Sisa Pembayaran:</strong></td>
                    <td>Rp {{ number_format($payment->remaining_amount, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <div style="background-color: #dbeafe; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #3b82f6;">
            <h3 style="margin-top: 0; color: #1e40af;">Langkah Selanjutnya:</h3>
            <ul style="color: #1e40af;">
                <li>Upload berkas yang diperlukan melalui link berikut:
                    <a href="{{ url('/rbi-documents/' . $participant->id) }}" style="color: #2563eb; font-weight: bold;">Upload Berkas RBI</a>
                </li>
                <li><strong>Berkas yang perlu disiapkan:</strong>
                    <ul>
                        <li>KTP</li>
                        <li>CV (Format PDF)</li>
                        <li>Photo 4x6 background merah (3 lembar)</li>
                        <li>Ijazah minimal SMA/SMK Sederajat</li>
                        <li>Pakta Integritas</li>
                        <li>Surat Keterangan Sehat</li>
                        <li>Surat Pengalaman Kerja minimal 3 Tahun di bidang mesin-mesin industri</li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</body>
</html>
