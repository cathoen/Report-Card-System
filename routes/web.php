<?php

use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ExtraController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Models\Extracurricular;
use App\Http\Controllers\DescriptionController;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\SumatifController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherExtraController;
use App\Http\Controllers\WaliKelasController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:teacher,admin')->group(function () {
    Route::get('/', [AuthController::class, 'view'])->name('login');
    Route::get('/siswa/login', function () {
        return view('login_siswa');
    });
    Route::post('/login', [AuthController::class, 'login'])->name('login.auth');
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/periods', [PeriodController::class, 'getPeriods'])->middleware('auth:teacher,admin')->name('getPeriods');

Route::prefix('teacher')->name('teacher.')->middleware('auth:teacher')->group(function () {
    Route::get('/home', [TeacherController::class, 'home'])->name('home');

    // Manage Subjects
    Route::get('/subjects', [TeacherController::class, 'subjects'])->name('subjects');
    Route::get('/subjects/{periodId}', [TeacherController::class, 'getSubjectsFromPeriod'])->name('subjects.period');
    Route::get('/subject/{subjectId}/{kelasId}', [TeacherController::class, 'showDataSiswa'])->name('sumatif.show');
    Route::post('/subjects/sync', [TeacherController::class, 'sync'])->name('subjects.sync');
    Route::post('/subject/{id}/sumatif/create', [SumatifController::class, 'createSumatif'])->name('sumatif.create');
    Route::post('/subject/{id}/sumatif/update-grade', [SumatifController::class, 'updateGrade'])->name('sumatif.updateGrade');
    Route::delete('/subject/{id}/sumatif/delete-grade', [SumatifController::class, 'deleteGrade']);
    Route::delete('/sumatif/delete/{id}', [SumatifController::class, 'delete'])->name('sumatif.delete');

    // Manage Description
    Route::get('/desc', [DescriptionController::class, 'desc'])->name('desc');
    Route::get('/desc/fetchDesc/{id}', [DescriptionController::class, 'fetchDesc'])->name('desc.fetch');
    Route::post('/desc/create', [DescriptionController::class, 'createDesc'])->name('desc.create');

    // Extracurriculars
    Route::prefix('extra')->name('extra.')->group(function () {
        Route::get('/extra', [TeacherExtraController::class, 'viewExtra'])->name('view');
        Route::get('/extra/data/{periodId}', [TeacherExtraController::class, 'getDataFromPeriod'])->name('data.period');
        Route::put('/guru/ekstra/{id}', [TeacherExtraController::class, 'updateExtra'])->name('update');
        Route::put('/extra/updateAll', [TeacherExtraController::class, 'updateAll'])->name('updateAll');
    });

    // Wali kelas
    Route::prefix('wali')->name('wali.')->group(function () {
        Route::get('/students', [WaliKelasController::class, 'students'])->name('students');
        Route::get('/students/data/{periodId}', [WaliKelasController::class, 'getStudentsFromPeriod'])->name('students.period');
        Route::put('/updateHadir/{id}', [AttendanceController::class, 'updateHadir'])->name('updateHadir');

        Route::get('/extras', [WaliKelasController::class, 'extras'])->name('extras');
        Route::get('/extras/{periodId}', [WaliKelasController::class, 'getExtrasFromPeriod'])->name('extras.period');

        Route::get('/subjects', [WaliKelasController::class, 'subjects'])->name('subjects');
        Route::get('/subjects/data/{periodId}', [WaliKelasController::class, 'getSubjectsFromPeriod'])->name('subjects.period');
        Route::get('/subject/{subjectId}/{kelasId}', [WaliKelasController::class, 'subjectGrades'])->name('sumatif.show');
        Route::get('/rapor/{studentId}', [WaliKelasController::class, 'rapor'])->name('rapor');
    });
});

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    // Manage students
    Route::get('/students', [StudentController::class, 'view'])->name('students');
    Route::get('/students/excel', [StudentController::class, 'excel'])->name('students.excel');
    Route::get('/students/data/{periodId}', [StudentController::class, 'getStudentsData'])->name('students.data');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/grades/{id}', [StudentController::class, 'getStudentsGrade'])->name('students.grade');
    Route::put('/students/update/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::get('/students/class', [StudentController::class, 'viewStudentClass'])->name('students.view.class');
    Route::post('/students/store/class', [StudentController::class, 'storeClass'])->name('students.store.class');
    Route::get('/students/extra', [StudentController::class, 'viewStudentExtra'])->name('students.view.extra');
    Route::post('/students/store/extra', [StudentController::class, 'storeExtra'])->name('students.store.extra');

    // Manage teachers
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers');
    Route::post('/teachers', [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/teachers/{id}', [TeacherController::class, 'delete'])->name('teachers.delete');
    Route::post('/assignTeacherstoSubject', [TeacherController::class, 'assignSubject'])->name('teachers.assign');
    Route::get('/teachers/{id}/subjects', [TeacherController::class, 'getSubjects'])->name('teachers.subjects');
    Route::delete('/teachers/deleteSubject/{id}', [TeacherController::class, 'deleteSubject'])->name('teachers.delete.subject');

    // Evaluation progress
    Route::get('/evaluation/{id}', [GradeController::class, 'evaluation'])->name('evaluation');
    Route::get('/extra/evaluation/{id}', [GradeController::class, 'extraEvaluation'])->name('evaluation.extra');

    // Manage extracurriculars
    Route::get('/extras', [ExtraController::class, 'view'])->name('extras');
    Route::apiResource('extras', ExtraController::class)->except('index');
    Route::get('/extras/data/{periodId}', [ExtraController::class, 'getExtrasData'])->name('extras.data');

    // Manage subjects
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects');
    Route::post('/subjects', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/subjects/{id}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/{id}', [SubjectController::class, 'delete'])->name('subjects.delete');
    Route::get('/subjects/{id}/teachers', [SubjectController::class, 'getTeachers'])->name('subjects.teachers');

    // Manage class
    Route::get('/classes', [ClassController::class, 'index'])->name('classes');
    Route::get('/classes/get/{period}', [ClassController::class, 'getClasses'])->name('classes.get');
    Route::get('/classes/students/{id}', [ClassController::class, 'getClassStudents'])->name('classes.students');
    Route::get('/classes/students/{kelasId}/{studentId}', [ClassController::class, 'getClassStudentRapor'])->name('classes.students.rapor');
    Route::post('/classes', [ClassController::class, 'create'])->name('classes.create');
    Route::delete('/classes/{id}', [ClassController::class, 'delete'])->name('classes.delete');
    Route::post('/class/assign-walikelas/{id}', [ClassController::class, 'assignWaliKelas'])->name('classes.assign.walikelas');
    Route::post('/assignClassesToSubject', [ClassController::class, 'assignSubject'])->name('classes.assign');
    Route::get('/classes/{id}/subjects', [ClassController::class, 'getSubjects'])->name('classes.subjects');
    Route::delete('/classes/deleteSubject/{id}', [ClassController::class, 'deleteSubject'])->name('classes.delete.subject');
    Route::post('/class/sync', [ClassController::class, 'sync'])->name('classes.sync');

    // Manage periods
    Route::get('/periods', [PeriodController::class, 'view'])->name('periods');
    Route::post('/periods', [PeriodController::class, 'store'])->name('periods.store');
    Route::patch('/periods/{id}', [PeriodController::class, 'update'])->name('periods.update');
});
