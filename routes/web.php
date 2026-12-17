<?php

use App\Http\Controllers\AcademicPeriodController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::view('/user/password', 'auth.password')->name('password.change');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/kelas', [ClassController::class, 'index'])->name('classes.index');
    Route::get('/kelas/baru', [ClassController::class, 'create'])->name('classes.create');
    Route::post('/kelas', [ClassController::class, 'store'])->name('classes.store');
    Route::get('/kelas/{class}/edit', [ClassController::class, 'edit'])->name('classes.edit');
    Route::put('/kelas/{class}', [ClassController::class, 'update'])->name('classes.update');
    Route::delete('/kelas/{class}', [ClassController::class, 'destroy'])->name('classes.destroy');

    Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
    Route::get('/pengguna/baru', [UserController::class, 'create'])->name('users.create');
    Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
    Route::get('/mata-kuliah', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/mata-kuliah/baru', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/mata-kuliah', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/mata-kuliah/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/mata-kuliah/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/mata-kuliah/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::get('/pengguna/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/pengguna/{user}/nonaktif', [UserController::class, 'deactivate'])->name('users.deactivate');

    Route::get('/periode', [AcademicPeriodController::class, 'index'])->name('periods.index');
    Route::get('/periode/baru', [AcademicPeriodController::class, 'create'])->name('periods.create');
    Route::post('/periode', [AcademicPeriodController::class, 'store'])->name('periods.store');
    Route::get('/periode/{period}/edit', [AcademicPeriodController::class, 'edit'])->name('periods.edit');
    Route::put('/periode/{period}', [AcademicPeriodController::class, 'update'])->name('periods.update');
    Route::post('/periode/{period}/aktifkan', [AcademicPeriodController::class, 'activate'])->name('periods.activate');
    Route::delete('/periode/{period}', [AcademicPeriodController::class, 'destroy'])->name('periods.destroy');

    Route::get('/kalender', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/kalender/baru', [CalendarController::class, 'create'])->name('calendar.create');
    Route::post('/kalender', [CalendarController::class, 'store'])->name('calendar.store');
    Route::get('/kalender/{event}/edit', [CalendarController::class, 'edit'])->name('calendar.edit');
    Route::put('/kalender/{event}', [CalendarController::class, 'update'])->name('calendar.update');
    Route::delete('/kalender/{event}', [CalendarController::class, 'destroy'])->name('calendar.destroy');

    Route::get('/dosen/kelas/{class}', function (\App\Models\CourseClass $class) {
        Gate::authorize('view', $class);
        return view('class.show', ['class' => $class]);
    })->name('dosen.classes.show');

    Route::get('/kelas/{class}/presensi', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/kelas/{class}/presensi', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::post('/presensi/{session}/tutup', [AttendanceController::class, 'close'])->name('attendance.close');
    Route::post('/presensi/{session}/hadir', [AttendanceController::class, 'checkin'])->name('attendance.checkin');
    Route::get('/presensi/rekap', [AttendanceController::class, 'recap'])->name('attendance.recap');
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history.index');

    Route::get('/kelas/{class}/materi', [MaterialController::class, 'index'])->name('materials.index');
    Route::get('/kelas/{class}/materi/baru', [MaterialController::class, 'create'])->name('materials.create');
    Route::post('/kelas/{class}/materi', [MaterialController::class, 'store'])->name('materials.store');
    Route::get('/materi/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
    Route::put('/materi/{material}', [MaterialController::class, 'update'])->name('materials.update');
    Route::delete('/materi/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
    Route::get('/materi/{material}/unduh', [MaterialController::class, 'download'])->name('materials.download');

    Route::get('/kelas/{class}/tugas', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/kelas/{class}/tugas/baru', [AssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/kelas/{class}/tugas', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/tugas/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('/tugas/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/tugas/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');

    Route::get('/tugas/{assignment}/jawaban', [SubmissionController::class, 'show'])->name('submissions.show');
    Route::post('/tugas/{assignment}/jawaban', [SubmissionController::class, 'store'])->name('submissions.store');
    Route::get('/tugas/{assignment}/nilai', [SubmissionController::class, 'results'])->name('submissions.results');
    Route::post('/tugas/{assignment}/publikasi', [SubmissionController::class, 'publish'])->name('submissions.publish');
    Route::put('/jawaban/{submission}/nilai', [SubmissionController::class, 'grade'])->name('submissions.grade');
    Route::get('/jawaban/{submission}/unduh', [SubmissionController::class, 'download'])->name('submissions.download');
});
