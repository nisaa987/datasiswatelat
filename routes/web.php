    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Admin\DashboardController;
    use App\Http\Controllers\Admin\PetugasController;
    use App\Http\Controllers\SiswaController;
    use App\Http\Controllers\KelasController;
    use App\Http\Controllers\KeterlambatanController;
    use App\Http\Controllers\ProfileController;
    Route::get('/', function () {
        return view('welcome');
    });
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])
        ->middleware(['auth', 'verified'])
        ->name('dashboard');

    //admin logim
Route::middleware('auth')->prefix('admin')->group(function () {

    // dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])
        ->name('admin.dashboard');

    // petugas
    Route::get('/petugas', [PetugasController::class, 'index'])
        ->name('admin.petugas');

    Route::post('/petugas/store', [PetugasController::class, 'store'])
        ->name('admin.petugas.store');

    // siswa
    Route::get('/data-siswa', [DashboardController::class, 'dataSiswa'])
        ->name('admin.siswa');

    Route::get('/data-siswa/{id}', [DashboardController::class, 'kelasDetail'])
        ->name('admin.siswa.kelas');

    Route::put('/data-siswa/{id}', [DashboardController::class, 'update'])
        ->name('admin.siswa.update');

        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
        Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
        Route::put('/siswa/{id}', [SiswaController::class, 'update'])
            ->name('siswa.update');
        // kelas
        Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
        Route::put('/kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');
        // cetak
        Route::get('/siswa/{id}/cetak', function ($id) {
            $siswa = \App\Models\Siswa::with(['kelas', 'keterlambatan'])->findOrFail($id);
            return view('admin.cetak', compact('siswa'));
        })->name('siswa.cetak');
        Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    });

    // petugas
    Route::middleware('auth')->group(function () {

        Route::get('/petugas/keterlambatan', [KeterlambatanController::class, 'index']);
        Route::post('/petugas/keterlambatan', [KeterlambatanController::class, 'store'])
    ->name('petugas.keterlambatan.store');

Route::get('/petugas/searchSiswa', 
    [KeterlambatanController::class, 'cariSiswa']
)->name('petugas.searchSiswa');


    });

    //profile (breeze)
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    require __DIR__.'/auth.php';
