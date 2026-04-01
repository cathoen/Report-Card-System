<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Authenticatable
{
    use HasFactory, HasUuids;

    protected $fillable = ['no_induk', 'nama', 'password'];

    public function subjects() {
        return $this->belongsToMany(Subject::class, 'detail_subjects', 'teacher_id', 'subject_id');
    }

    public function kelas() {
        return $this->hasOne(Kelas::class, 'wali_kelas');
    }

    public function classes() {
        return $this->hasMany(Kelas::class, 'wali_kelas');
    }

    public function extracurriculars() {
        return $this->hasMany(Extracurricular::class, 'teacher_id');
    }
}
