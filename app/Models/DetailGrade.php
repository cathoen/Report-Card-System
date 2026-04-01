<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailGrade extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'detail_grades';

    protected $fillable = ['detail_subject_class_id', 'grade_id', 'high_description', 'low_description', 'period_id'];

    public function grade() {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function detailSubjectClass() {
        return $this->belongsTo(DetailSubjectClass::class, 'detail_subject_class_id', 'id');
    }

    public function detailSubject() {
        return $this->hasOneThrough(
            DetailSubject::class,
            DetailSubjectClass::class,
            'id',
            'id',
            'detail_subject_class_id',
            'detail_subject_id'
        );
    }

    public function period() {
        return $this->belongsTo(Period::class);
    }

    public function studentGrades() {
        return $this->hasMany(StudentGrade::class, 'detail_grades_id', 'id');
    }

    public function student_grades() {
        return $this->belongsToMany(Student::class, 'student_grades', 'detail_grades_id', 'student_id')->withPivot('grade');
    }
}
