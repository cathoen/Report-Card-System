<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['nama', 'slug'];

    public function detailGrades() {
        return $this->hasMany(DetailGrade::class, 'grade_id', 'id');
    }
}
