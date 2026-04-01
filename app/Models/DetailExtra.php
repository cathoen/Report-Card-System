<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailExtra extends Model
{
    use HasFactory;

    protected $fillable = ['extracurricular_id', 'student_id', 'grade'];

    public $timestamps = false;
}
