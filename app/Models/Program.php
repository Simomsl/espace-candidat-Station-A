<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'image' ,'user_id','program_id'];

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function trainings()
    {
        return $this->hasMany(Training::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
