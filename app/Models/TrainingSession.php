<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_id',
        'session_number',
        'session_date',
        'location',
        'qr_token',
    ];

    protected $casts = [
        'session_date' => 'datetime',
    ];

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Retourne l'URL de scan du QR code pour cette séance
     */
    public function getScanUrlAttribute(): string
    {
        return route('attendance.scan', $this->qr_token);
    }

    /**
     * Vérifie si un utilisateur donné est déjà présent pour cette séance
     */
    public function isAttendedBy(int $userId): bool
    {
        return $this->attendances()->where('user_id', $userId)->exists();
    }
}
