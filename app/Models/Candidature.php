<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'program_id',
        'project_name',
        'full_name',
        'address',
        'cin',
        'phone',
        'email',
        'birth_date',
        'education_level',
        'profession',
        'thematics',
        'avancement',
        'statut_juridique',
        'description',
        'beneficiaires',
        'realisations',
        'budget_estimation',
        'innovation_side',
        'expectations',
        'status',
        'note_admin'
    ];

    // إضافة هذه الخاصية ليقوم Laravel بفك الـ JSON تلقائياً
    protected $casts = [
        'thematics' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function trainings()
    {
        return $this->belongsToMany(Training::class, 'candidature_training')
            ->withTimestamps();
    }
}