<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'location',
        'start_date',
        'total_sessions',
        'program_id',
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    public function sessions()
    {
        return $this->hasMany(TrainingSession::class)->orderBy('session_number');
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function candidatures()
    {
        return $this->belongsToMany(Candidature::class, 'candidature_training')
            ->withTimestamps();
    }

    /**
     * Nombre de présences validées pour cette formation (tous candidats confondus)
     */
    public function getTotalAttendancesAttribute(): int
    {
        return $this->sessions()->withCount('attendances')->get()->sum('attendances_count');
    }
}
