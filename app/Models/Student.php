<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['no_absen', 'no_induk', 'nama', 'gender', 'kelas_id', 'sakit', 'izin', 'alpha'];

    public function kelas() {
        return $this->belongsTo(Kelas::class);
    }

    public function extracurriculars() {
        return $this->belongsToMany(Extracurricular::class, 'detail_extracurriculars', 
        'student_id', 'extracurricular_id')
        ->withPivot('grade');
    }

    public function grades() {
        return $this->hasMany(StudentGrade::class, 'student_id', 'id');
    }

    public function studentGrades() {
        return $this->hasMany(StudentGrade::class);
    }

    public function period() {
        return $this->belongsTo(Period::class);
    }
}
