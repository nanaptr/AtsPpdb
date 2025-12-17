<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;


    protected $fillable = [
        'name',
        'nisn',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'no_hp',
        'school_origin',
        'status',
    ];

    protected $dates = ['deleted_at'];

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function documents()
    {
        return $this->hasOne(Document::class);
    }
}
