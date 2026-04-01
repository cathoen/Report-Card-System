<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['year', 'semester', 'default'];

    public static function getActivePeriodId() {
        return Period::where('default', 1)->first()->id;
    }

    public function kelas() {
        return $this->hasMany(Kelas::class, 'kelas_id');
    }
}
