<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['kelas', 'paralel', 'wali_kelas', 'period_id'];

    public function students() {
        return $this->hasMany(Student::class, 'kelas_id');
    }

    public function wali_kelas() {
        return $this->belongsTo(Teacher::class, 'wali_kelas', 'id');
    }

    public function period() {
        return $this->belongsTo(Period::class);
    }

    public function detailSubjectClass() {
        return $this->hasMany(DetailSubjectClass::class, 'kelas_id');
    }
}
