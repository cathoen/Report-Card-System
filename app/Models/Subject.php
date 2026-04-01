<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['name', 'slug'];

    public function teachers() {
        return $this->belongsToMany(Teacher::class, 'detail_subjects', 'subject_id', 'teacher_id');
    }
}
