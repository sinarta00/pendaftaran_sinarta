<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RbiDocumentUpload extends Model
{
    use HasFactory;

    protected $fillable = [
        'rbi_participant_id',
        'ktp_number',
        'diploma_number',
        'scan_ktp',
        'cv_file',
        'photo_file',
        'scan_diploma',
        'integrity_pact',
        'health_certificate',
        'work_experience_letter',
    ];

    public function participant()
    {
        return $this->belongsTo(RbiParticipant::class, 'rbi_participant_id');
    }
}
