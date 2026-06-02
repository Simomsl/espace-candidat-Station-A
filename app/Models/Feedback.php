<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    // Pluralize database table because standard generated table name by artisan for Feedback is 'feedback'
    protected $table = 'feedback';

    protected $fillable = ['user_id', 'message', 'created_by'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
