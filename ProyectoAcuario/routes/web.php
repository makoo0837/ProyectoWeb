<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TimeslotController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SpeciesController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CustomerController;

// Admin Controllers
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\ExhibitionController as AdminExhibitionController;
use App\Http\Controllers\admin\BookingController as AdminBookingController;
use App\Http\Controllers\admin\TimeSlotController as AdminTimeSlotController;
use App\Http\Controllers\admin\ReportController;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (Clientes) - No requiere login
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [ExhibitionController::class, 'index'])->name('home');

// Catálogo de exhibiciones
Route::get('/exhibitions', [ExhibitionController::class, 'index'])->name('exhibitions.index');
Route::get('/exhibitions/{slug}', [ExhibitionController::class, 'show'])->name('exhibitions.show');

// API: Obtener horarios disponibles para una fecha (AJAX)
Route::get('/exhibitions/{slug}/timeslots', [TimeslotController::class, 'index'])->name('exhibitions.timeslots');

// Reservas (Checkout)
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');

// Catálogo de especies (opcional)
Route::get('/species', [SpeciesController::class, 'index'])->name('species.index');
Route::get('/species/{id}', [SpeciesController::class, 'show'])->name('species.show');

// Rutas informativas
Route::view('/about', 'pages.about')->name('about');
Route::view('/visitor-info', 'pages.visitor-info')->name('visitor-info');
Route::view('/faq', 'pages.faq')->name('faq');
Route::get('/ocean-learn', [PageController::class, 'oceanLearn'])->name('ocean-learn');

/*
|--------------------------------------------------------------------------
| RUTAS DE AUTENTICACIÓN BÁSICA (Manuales - Sin Breeze)
|--------------------------------------------------------------------------
*/

// Mostrar formulario de login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Procesar login
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        // Redirigir según el rol del usuario
        $role = Auth::user()->role;
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if ($role === 'staff') {
            return redirect()->route('staff.validator');
        }
        return redirect()->route('home');
    }

    return back()->withErrors(['email' => 'Credenciales incorrectas.'])->onlyInput('email');
})->name('login.store');

// Cerrar sesión
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout');

// Mostrar formulario de registro
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Procesar registro
Route::post('/register', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'role' => 'customer', // Rol por defecto
    ]);

    Auth::login($user);
    return redirect()->route('home');
})->name('register.store');
/*
|--------------------------------------------------------------------------
| RUTAS DE CLIENTE (Requiere login - Rol: customer)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/bookings', [CustomerController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
    Route::put('/profile', [CustomerController::class, 'updateProfile'])->name('profile.update');
});
/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (Requiere login - Cualquier rol)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Dejar reseñas (solo usuarios logueados)
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    
    // Validar QR (Staff - requiere autenticación)
    Route::post('/tickets/validate-qr', [TicketController::class, 'validateQr'])->name('tickets.validate-qr');
});

/*
|--------------------------------------------------------------------------
| RUTAS DE STAFF (Validación de entradas - Rol: staff o admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:staff,admin'])->prefix('staff')->name('staff.')->group(function () {
    
    // Vista del validador de QR
    Route::get('/validator', function () {
        return view('staff.validator');
    })->name('validator');
    
    // API de validación
    Route::post('/tickets/validate', [TicketController::class, 'validateQr'])->name('tickets.validate');
});

/*
|--------------------------------------------------------------------------
| RUTAS DE ADMINISTRACIÓN (Panel Admin - Solo rol: admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Reportes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/download', [ReportController::class, 'downloadCsv'])->name('reports.download');
    
    // CRUD de Exhibiciones (Admin)
    Route::resource('exhibitions', AdminExhibitionController::class);

    // RUTAS DE ESPECIES PARA EL ADMINISTRADOR
    Route::get('/species', [SpeciesController::class, 'adminIndex'])->name('species.index');
    Route::get('/species/create', [SpeciesController::class, 'create'])->name('species.create');
    Route::post('/species', [SpeciesController::class, 'store'])->name('species.store');
    Route::get('/species/{id}', [SpeciesController::class, 'adminShow'])->name('species.show');
    Route::get('/species/{id}/edit', [SpeciesController::class, 'edit'])->name('species.edit');
    Route::put('/species/{id}', [SpeciesController::class, 'update'])->name('species.update');
    Route::delete('/species/{id}', [SpeciesController::class, 'destroy'])->name('species.destroy');
    
    // Gestión de Reservas (Admin)
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/bookings/{booking}/confirm', [AdminBookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/complete', [AdminBookingController::class, 'complete'])->name('bookings.complete');
    
    // Gestión de Franjas Horarias (Admin)
    Route::get('/timeslots', [AdminTimeSlotController::class, 'index'])->name('timeslots.index');
    Route::get('/timeslots/create', [AdminTimeSlotController::class, 'create'])->name('timeslots.create');
    Route::post('/timeslots', [AdminTimeSlotController::class, 'store'])->name('timeslots.store');
    Route::get('/timeslots/{timeSlot}', [AdminTimeSlotController::class, 'show'])->name('timeslots.show');
    Route::get('/timeslots/{timeSlot}/edit', [AdminTimeSlotController::class, 'edit'])->name('timeslots.edit');
    Route::put('/timeslots/{timeSlot}', [AdminTimeSlotController::class, 'update'])->name('timeslots.update');
    Route::delete('/timeslots/{timeSlot}', [AdminTimeSlotController::class, 'destroy'])->name('timeslots.destroy');
    
    // Generación masiva de franjas horarias
    Route::post('/timeslots/generate-bulk', [AdminTimeSlotController::class, 'generateBulk'])->name('timeslots.generate-bulk');
    
    // Abrir/Cerrar franjas
    Route::post('/timeslots/{timeSlot}/close', [AdminTimeSlotController::class, 'close'])->name('timeslots.close');
    Route::post('/timeslots/{timeSlot}/open', [AdminTimeSlotController::class, 'open'])->name('timeslots.open');
});

/*
|--------------------------------------------------------------------------
| RUTAS DE AUTENTICACIÓN (Laravel Breeze/Jetstream)
|--------------------------------------------------------------------------
*/
//require __DIR__.'/auth.php';