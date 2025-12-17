<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'kk',
        'akte',
        'ijazah',
        'foto',
        'is_verified'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}

