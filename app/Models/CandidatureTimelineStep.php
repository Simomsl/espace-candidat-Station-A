<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidatureTimelineStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidature_id',
        'step_number',
        'status',
        'comment',
        'status_date',
    ];

    protected $casts = [
        'status_date' => 'datetime',
    ];

    public function candidature()
    {
        return $this->belongsTo(Candidature::class);
    }
}
