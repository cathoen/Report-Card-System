<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Utils\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodController extends Controller
{
    use HttpResponse;

    public function view() {
        $data['title'] = 'Data periode';
        $data['periods'] = Period::all();
        return view('admin.periods', $data);
    }

    public function store(Request $request) {
        $nowPeriod = Period::find(Period::getActivePeriodId());

        DB::beginTransaction();
        try {
            Period::create([
                'year' => $nowPeriod->semester == 1 ? $nowPeriod->year : ($nowPeriod->year + 1),
                'semester' => $nowPeriod->semester == 1 ? ($nowPeriod->semester + 1) : 1,
                'default' => true
            ]);
            $nowPeriod->update(['default' => false]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error($e->getMessage());
        }

        return $this->success('Berhasil menambah periode baru');
    }

    public function update($id) {
        $nowPeriod = Period::find(Period::getActivePeriodId());
        $periodChange = Period::find($id);

        DB::beginTransaction();
        try {
            $nowPeriod->update(['default' => false]);
            $periodChange->update(['default' => true]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error($e->getMessage());
        }

        return $this->success('Berhasil melakukan update periode');
    }
    
    public function getPeriods() {
        $periods = Period::orderBy('default', 'DESC')->orderBy('year')->orderBy('semester')->get();

        return $this->success('Successfully retrieved period data', $periods);
    }
}
