<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidatureTraining extends Model
{
    use HasFactory;

    protected $table = 'candidature_training';

    protected $fillable = [
        'candidature_id',
        'training_id',
    ];

    public function candidature()
    {
        return $this->belongsTo(Candidature::class);
    }

    public function training()
    {
        return $this->belongsTo(Training::class);
    }
}
