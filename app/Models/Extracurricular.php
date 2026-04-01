<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['name', 'slug', 'teacher_id', 'period_id'];

    public function students() {
        return $this->belongsToMany(Student::class, 'detail_extracurriculars', 'extracurricular_id', 'student_id')
        ->withPivot('grade');
    }

    public function teacher() {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function period() {
        return $this->belongsTo(Period::class);
    }
}