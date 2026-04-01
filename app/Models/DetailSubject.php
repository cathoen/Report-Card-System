<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailSubject extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'detail_subjects';

    protected $fillable = ['subject_id', 'teacher_id', 'period_id'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function kelas() {
        return $this->belongsToMany(Kelas::class, 'detail_subject_class', 'detail_subject_id', 'kelas_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function detailSubjectClasses()
    {
        return $this->hasMany(DetailSubjectClass::class, 'detail_subject_id');
    }
}
