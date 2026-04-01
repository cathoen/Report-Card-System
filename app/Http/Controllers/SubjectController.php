<?php

namespace App\Http\Controllers;

use App\Models\DetailSubject;
use App\Models\Period;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::all();
        return view('admin.subjects', ['title' => 'Data Mata Pelajaran', 'subjects' => $subjects]);
    }

    public function create(Request $request)
    {
        $validator = [
            'name' => 'required|string|min:3|max:255',
            'slug' => 'required|string|min:3|max:255',
        ];

        $messages = [
            'required' => ':attribute harus diisi',
            'string' => ':attribute harus berupa string',
            'min' => ':attribute minimal :min karakter',
            'max' => ':attribute maksimal :max karakter',
        ];

        $attributes = [
            'name' => 'Name',
            'slug' => 'Slug',
        ];

        $valid = Validator::make($request->only(['name', 'slug']), $validator, $messages, $attributes);

        if ($valid->fails()) {
            return redirect()->route('admin.subjects')->with('error', $valid->errors()->first());
        }

        $subject = new Subject();
        $subject->name = $request->name;
        $subject->slug = $request->slug;
        $subject->save();
        return redirect()->route('admin.subjects')->with('success', 'Data mata pelajaran berhasil ditambahkan');
    }

    public function update(Request $request)
    {
        $validator = [
            'name' => 'required|string|min:3|max:255',
            'slug' => 'required|string|min:3|max:255',
        ];

        $messages = [
            'required' => ':attribute harus diisi',
            'string' => ':attribute harus berupa string',
            'min' => ':attribute minimal :min karakter',
            'max' => ':attribute maksimal :max karakter',
        ];

        $attributes = [
            'name' => 'Name',
            'slug' => 'Slug',
        ];

        $valid = Validator::make($request->only(['name', 'slug']), $validator, $messages, $attributes);

        if ($valid->fails()) {
            return response()->json(['error' => $valid->errors()->first()]);
        }

        $subject = Subject::find($request->id);
        $subject->name = $request->name;
        $subject->slug = $request->slug;
        $subject->save();
        return response()->json(['success' => 'Data mata pelajaran berhasil diubah']);
    }

    public function delete(Request $request)
    {
        $subject = Subject::find($request->id);

        if ($subject->teachers->count() > 0) {
            return response()->json(['error' => 'Data mata pelajaran tidak bisa dihapus karena memiliki data guru']);
        }

        $subject->delete();
        return response()->json(['success' => 'Data mata pelajaran berhasil dihapus']);
    }

    public function getTeachers($id)
    {
        $periodID = Period::where('default', 1)->first()->id;
        $teachers = DetailSubject::where('subject_id', $id)->whereHas('kelas', function($query) use ($periodID) {
            $query->where('period_id', $periodID);
        })->get();
        if ($teachers->count() == 0) {
            return response()->json(['error' => 'Belum ada guru aktif di mata pelajaran ini']);
        }
        $html = '<div class="flex flex-col">
                    <div class="overflow-x-hidden sm:-mx-6 lg:-mx-8">
                        <div class="inline-block min-w-full py-2 sm:px-6 lg:px-8">
                        <div class="overflow-hidden">
                            <table
                            class="min-w-full border border-neutral-200 text-center text-sm font-light text-surface dark:border-white/10 dark:text-white">
                            <thead
                                class="border-b border-neutral-200 font-medium dark:border-white/10">
                                <tr>
                                <th
                                    scope="col"
                                    class="border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                                    Nomor Induk
                                </th>
                                <th
                                    scope="col"
                                    class="border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                                    Nama
                                </th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($teachers as $teacher) {
            $html .= '<tr class="border-b border-neutral-200 dark:border-white/10">
                        <td
                            class="whitespace-nowrap border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                            ' . $teacher->teacher->no_induk . '
                        </td>
                        <td
                            class="whitespace-nowrap border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                            ' . $teacher->teacher->nama . '
                        </td>
              </tr>';
        }
        $html .= '</tbody>
                        </table>
                    </div>
                    </div>
                </div>
                </div>';


        return response()->json(['success' => $html]);
    }
}
