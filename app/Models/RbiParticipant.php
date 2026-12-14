<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RbiParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_number',
        'full_name',
        'email',
        'phone',
        'birth_place',
        'birth_date',
        'gender',
        'domisili_kota',
        'education',
        'training_schedule_id',
        'work_experience_years',
        'company_name',
        'information_source',
        'agreement_checkbox',
        'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'agreement_checkbox' => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($participant) {
            $participant->registration_number = 'RBI-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        });
    }

    public function getPriceAttribute(): float
    {
        return (float) ($this->trainingSchedule?->price ?? 4000000);
    }

    public function trainingSchedule()
    {
        return $this->belongsTo(TrainingSchedule::class);
    }

    public function documentUploads()
    {
        return $this->hasOne(RbiDocumentUpload::class);
    }

    public function payments()
    {
        return $this->hasMany(RbiPayment::class);
    }
}
