<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public function candidature()
    {
        return $this->hasOne(Candidature::class);
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'task_user')
            ->withPivot('status', 'file_path', 'completed_at')
            ->withTimestamps();
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }

    public function attestations()
    {
        return $this->hasMany(Attestation::class)->latest();
    }

    /**
     * Calcule le pourcentage de progression global du candidat en formation
     */
    public function getTrainingProgressAttribute(): int
    {
        $totalSessions = \App\Models\TrainingSession::count();
        if ($totalSessions === 0) return 0;
        $attended = $this->attendances()->count();
        return min(100, (int) round(($attended / $totalSessions) * 100));
    }

    /**
     * Progression pour une formation spécifique
     */
    public function progressForTraining(Training $training): array
    {
        $sessions = $training->sessions()->pluck('id');
        $total = $sessions->count();
        $attended = $this->attendances()->whereIn('training_session_id', $sessions)->count();
        $pct = $total > 0 ? min(100, (int) round(($attended / $total) * 100)) : 0;
        return [
            'total' => $total,
            'attended' => $attended,
            'pct' => $pct,
        ];
    }
}
