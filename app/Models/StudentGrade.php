<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentGrade extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'student_grades';
    protected $fillable = ['detail_grades_id', 'student_id', 'grade'];

    public function detailGrade() {
        return $this->belongsTo(DetailGrade::class, 'detail_grades_id', 'id');
    }

    public function student() {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }
}
