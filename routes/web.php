<?php

/**
 * Routes Configuration
 * 
 * This file defines all application routes including authentication,
 * note management, and utility endpoints.
 */

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\NotesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
*/

/**
 * Root Route
 * 
 * Redirects authenticated users to the notes dashboard.
 * Non-authenticated users are redirected to the login page
 * by the 'auth' middleware.
 */
Route::get('/', function () {
    return redirect('/notes');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

/**
 * Login Routes
 * 
 * GET: Displays the login form
 * POST: Processes login credentials
 * 
 * The login route name is used for the 'auth' middleware redirects
 * and for generating login links.
 */
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

/**
 * Logout Route
 * 
 * POST request to logout the current user.
 * Must be a POST request to prevent CSRF attacks.
 */
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/**
 * Registration Routes
 * 
 * GET: Displays the registration form
 * POST: Processes new user registration
 */
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Notes Resource Routes
|--------------------------------------------------------------------------
*/

/**
 * Notes CRUD Operations
 * 
 * Creates all standard RESTful routes for note management:
 * - GET    /notes          → index()   - List all notes
 * - GET    /notes/create   → create()  - Show create form
 * - POST   /notes          → store()   - Save new note
 * - GET    /notes/{id}     → show()    - View single note
 * - GET    /notes/{id}/edit→ edit()    - Show edit form
 * - PUT    /notes/{id}     → update()  - Update note
 * - DELETE /notes/{id}     → destroy() - Delete note
 * 
 * All routes are protected by the 'auth' middleware,
 * requiring users to be logged in.
 */
Route::resource('notes', NotesController::class)->middleware('auth');

/*
|--------------------------------------------------------------------------
| Server Information Endpoint
|--------------------------------------------------------------------------
*/

/**
 * Health Check / Server Info Endpoint
 * 
 * Returns JSON with application metadata including:
 * - Application name (from config)
 * - Server hostname
 * - Current timestamp
 * 
 * Useful for monitoring, load balancer health checks,
 * and debugging deployment configurations.
 */
Route::get('/server', function () {
    return response()->json([
        'application' => config('app.name'),
        'instance' => gethostname(),
        'timestamp' => now()->toDateTimeString(),
    ]);
});

/**
 * Legacy Server Endpoint (Commented Out)
 * 
 * Previous implementation that only returned a message and hostname.
 * Kept for reference but replaced with more detailed version above.
 */
/*Route::get('/server', function () {
    return response()->json([
        'message' => 'Laravel Notes App',
        'instance' => gethostname(),
    ]);
});*/