<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\Period;
use App\Models\Student;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;

class StudentsImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    public $errors = [];
    protected $currentRow = 0;

    public function model(array $row)
    {
        $this->currentRow++;
        if (empty($row[0]) || $row[0] === 'NO. ABSEN') {
            return null;
        }

        $romans = array(
            'M' => 1000,
            'CM' => 900,
            'D' => 500,
            'CD' => 400,
            'C' => 100,
            'XC' => 90,
            'L' => 50,
            'XL' => 40,
            'X' => 10,
            'IX' => 9,
            'V' => 5,
            'IV' => 4,
            'I' => 1,
        );

        $result = 0;
        $roman = explode(' ', $row[4])[0];

        foreach ($romans as $key => $value) {
            while (strpos($roman, $key) === 0) {
                $result += $value;
                $roman = substr($roman, strlen($key));
            }
        }

        if (Kelas::where('kelas', $result)->where('paralel', explode(' ', $row[4])[1])->where('period_id', Period::getActivePeriodId())->first() == null) {
            try {
                Kelas::create([
                    'kelas' => $result,
                    'paralel' => explode(' ', $row[4])[1],
                    'period_id' => Period::getActivePeriodId()
                ]);
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }
        }

        try {
            Student::create([
                'no_absen' => $row[0],
                'no_induk' => $row[1],
                'nama' => $row[2],
                'gender' => $row[3],
                'kelas_id' => Kelas::where('kelas', $result)->where('paralel', explode(' ', $row[4])[1])->where('period_id', Period::getActivePeriodId())->first()->id
            ]);
        } catch (\Exception $e) {
            $this->errors[] = $this->currentRow;
            Log::error($e->getMessage());
        }
    }

    public function rules(): array
    {
        return [];
    }
}
