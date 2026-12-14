<?php
namespace App\Enums;

enum InformationSource: string
{
    case RekomendasiTeman = 'Rekomendasi teman/rekan kerja';
    case AlumniSinarta = 'Alumni Sinarta';
    case PerusahaanHrdAtasan = 'Perusahaan/HRD/Atasan';
    case KampusBemOrganisasi = 'Kampus/BEM/Organisasi';
    case BrosurOffline = 'Brosur (Offline)';
    case ReklameBalihoSpanduk = 'Reklame/Baliho/Spanduk';
    case Instagram = 'Instagram';
    case Facebook = 'Facebook';
    case Tiktok = 'Tiktok';
    case Whatsapp = 'Whatsapp';

    public function label(): string
    {
        return match($this) {
            self::RekomendasiTeman => 'Rekomendasi teman/rekan kerja',
            self::AlumniSinarta => 'Alumni Sinarta',
            self::PerusahaanHrdAtasan => 'Perusahaan/HRD/Atasan',
            self::KampusBemOrganisasi => 'Kampus/BEM/Organisasi',
            self::BrosurOffline => 'Brosur (Offline)',
            self::ReklameBalihoSpanduk => 'Reklame/Baliho/Spanduk',
            self::Instagram => 'Instagram',
            self::Facebook => 'Facebook',
            self::Tiktok => 'Tiktok',
            self::Whatsapp => 'Whatsapp',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($case) => [$case->value => $case->label()])
            ->all();
    }
}
