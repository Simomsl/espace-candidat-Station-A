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

    public function timelineSteps()
    {
        return $this->hasMany(CandidatureTimelineStep::class)->orderBy('step_number');
    }

    /**
     * Get or initialize the 7 timeline steps for this candidature.
     * Syncs step 2 (Affectation) with actual program assignment state:
     * - completed if program_id is set
     * - active (en attente) if not yet assigned
     */
    public function getInitializedSteps()
    {
        $steps = $this->timelineSteps;
        if ($steps->count() === 0) {
            $step2Status = $this->program_id ? 'completed' : 'active';
            $step2Comment = $this->program_id
                ? 'Affectation au programme : ' . ($this->program->title ?? 'Programme #' . $this->program_id)
                : 'Affectation à un programme — en attente.';
            $step2Date = $this->program_id ? now() : null;

            $initialData = [
                1 => ['status' => 'completed', 'comment' => 'Candidature soumise avec succès.', 'date' => $this->created_at],
                2 => ['status' => $step2Status, 'comment' => $step2Comment, 'date' => $step2Date],
                3 => ['status' => 'pending', 'comment' => 'Dossier en cours d\'analyse.', 'date' => null],
                4 => ['status' => 'pending', 'comment' => 'Entretien programmé (si applicable).', 'date' => null],
                5 => ['status' => 'pending', 'comment' => 'Candidature acceptée ou refusée.', 'date' => null],
                6 => ['status' => $this->program_id ? 'active' : 'pending', 'comment' => 'Participation aux formations.', 'date' => null],
                7 => ['status' => 'pending', 'comment' => 'Programme terminé.', 'date' => null],
            ];

            foreach ($initialData as $num => $info) {
                $this->timelineSteps()->create([
                    'step_number' => $num,
                    'status' => $info['status'],
                    'comment' => $info['comment'],
                    'status_date' => $info['date'],
                ]);
            }
            $steps = $this->timelineSteps()->orderBy('step_number')->get();
        } else {
            // Sync step 2 with current program assignment state
            $step2 = $steps->firstWhere('step_number', 2);
            if ($step2) {
                if ($this->program_id && $step2->status !== 'completed') {
                    $step2->update([
                        'status' => 'completed',
                        'status_date' => $step2->status_date ?? now(),
                        'comment' => 'Affectation au programme : ' . ($this->program->title ?? 'Programme #' . $this->program_id),
                    ]);
                } elseif (!$this->program_id && $step2->status === 'pending') {
                    $step2->update([
                        'status' => 'active',
                        'comment' => 'Affectation à un programme — en attente.',
                    ]);
                }
            }
            // Sync step 6 with program assignment
            $step6 = $steps->firstWhere('step_number', 6);
            if ($step6 && $this->program_id && $step6->status === 'pending') {
                $step6->update(['status' => 'active', 'status_date' => now()]);
            }
            $steps = $this->timelineSteps()->orderBy('step_number')->get();
        }
        return $steps;
    }
}