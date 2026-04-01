<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\Period;
use App\Models\Teacher;
use App\Utils\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\returnSelf;

class ExtraController extends Controller
{
    use HttpResponse;
    public function view()
    {
        return view('admin.extra', [
            'title' => 'Data Ekstrakurikuler',
            'extras' => Extracurricular::with(['teacher'])->where('period_id', Period::getActivePeriodId())->get(),
            'teachers' => Teacher::all()
        ]);
    }

    public function getExtrasData($periodId)
    {
        $extras = Extracurricular::with(['teacher'])->where('period_id', $periodId)->get();

        return response()->json(['extras' => $extras]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'name' => 'required|string',
            'slug' => 'required|string',
            'teacher_id' => 'required|exists:teachers,id'
        ]);

        if ($valid->fails())
            return $this->error($valid->errors()->first());

        $data = $valid->valid();

        $data['period_id'] = Period::getActivePeriodId();
        try {
            Extracurricular::create($data);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }

        return $this->success('Berhasil membuat ekstrakurikuler baru !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $extra = Extracurricular::find($id);
        if (!$extra)
            return $this->error('Extracurricular not found !');

        $valid = Validator::make($request->all(), [
            'name' => 'required|string',
            'slug' => 'required|string',
            'teacher_id' => 'required|exists:teachers,id'
        ]);

        if ($valid->fails())
            return $this->error($valid->errors()->first());

        try {
            $extra->update($valid->valid());
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }

        return $this->success('Berhasil melakukan update ekstrakurikuler !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $extra = Extracurricular::find($id);
        if (!$extra)
            return $this->error('Extracurricular not found !');

        try {
            $extra->delete();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }

        return $this->success('Berhasil melakukan delete ekstrakurikuler !');
    }
}
