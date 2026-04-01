<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailSubjectClass extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'detail_subject_class';

    protected $fillable = ['detail_subject_id', 'kelas_id'];

    public function detail_subject()
    {
        return $this->belongsTo(DetailSubject::class, 'detail_subject_id');
    }

    public function detailSubject()
    {
        return $this->belongsTo(DetailSubject::class, 'detail_subject_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function detailGrades() {
        return $this->hasMany(DetailGrade::class);
    }
}
