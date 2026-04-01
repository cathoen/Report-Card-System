<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailExtracurricular extends Model
{
    use HasFactory;

    protected $table = 'detail_extracurriculars';
    protected $fillable = ['extracurricular_id', 'student_id', 'period_id', 'grade'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function extracurricular() {
        return $this->belongsTo(Extracurricular::class);
    }
}
