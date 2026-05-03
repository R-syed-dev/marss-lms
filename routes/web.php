<?php

use App\Http\Controllers\Admin\AdminAttendanceController;
use App\Http\Controllers\Admin\AdminCertificateController;
use App\Http\Controllers\Admin\AdminTrainingCompletedController;
use App\Http\Controllers\Admin\AdminFormSubmissionController;
use App\Http\Controllers\Admin\AdminFormController;
use App\Http\Controllers\Admin\AdminPermissionController;
use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AdminTrainingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminVolunteerApplicationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Volunteer\ChangePasswordController;
use App\Http\Controllers\Volunteer\DashboardController as VolunteerDashboardController;
use App\Http\Controllers\Volunteer\ProfileController as VolunteerProfileController;
use App\Http\Controllers\Volunteer\VolunteerTrainingCompletedController;
use App\Http\Controllers\Volunteer\VolunteerFormController;
use App\Http\Controllers\Volunteer\VolunteerRegistrationController;
use App\Http\Controllers\Volunteer\VolunteerTrainingController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', function () {
    return view('pages.landing');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:auth.login');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:auth.register');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:auth.password-email')->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->middleware('throttle:auth.password-reset')->name('password.update');
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
});
Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)->middleware('signed')->name('verification.verify');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Legacy dashboard redirect (old volunteer URL) — send to role-specific dashboard
Route::get('/dashboard', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }
    /** @var User $user */
    $user = Auth::user();
    if ($user->hasRole('Admin')) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('volunteer.dashboard');
})->middleware('auth')->name('dashboard');

// Volunteer (authenticated, role:Volunteer) — AdminLTE layout, prefix /volunteer
Route::prefix('volunteer')->middleware(['auth', 'role:Volunteer'])->name('volunteer.')->group(function () {
    Route::get('/dashboard', [VolunteerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [VolunteerProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [VolunteerProfileController::class, 'edit'])->name('profile.edit');
    Route::match(['put', 'patch'], '/profile', [VolunteerProfileController::class, 'update'])->name('profile.update');
    Route::get('/password/change', [ChangePasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [ChangePasswordController::class, 'change'])->name('password.change.post');
    Route::get('/trainings', [VolunteerTrainingController::class, 'index'])->name('trainings.index');
    Route::post('/trainings/{training}/enroll', [VolunteerTrainingController::class, 'enroll'])->name('trainings.enroll');
    Route::get('/trainings/assignments/{assignment}', [VolunteerTrainingController::class, 'show'])->name('trainings.show');
    Route::post('/trainings/assignments/{assignment}/modules/{module}/complete', [VolunteerTrainingController::class, 'completeModule'])->name('trainings.complete-module');
    Route::post('/trainings/assignments/{assignment}/external-certificate', [VolunteerTrainingController::class, 'storeExternalCertificate'])->name('trainings.external-certificate.store');
    Route::get('/forms', function () {
        return redirect()->route('volunteer.forms.fill');
    })->name('forms.index');
    Route::get('/forms/fill', [VolunteerFormController::class, 'fill'])->name('forms.fill');
    Route::post('/forms/fill', [VolunteerFormController::class, 'fillSubmit'])->name('forms.fill.submit');
    Route::get('/forms/volunteer-registration', [VolunteerRegistrationController::class, 'show'])->name('forms.volunteer-registration');
    Route::post('/forms/volunteer-registration', [VolunteerRegistrationController::class, 'submit'])->name('forms.volunteer-registration.submit');
    Route::get('/forms/submissions', [VolunteerFormController::class, 'submissionsIndex'])->name('forms.submissions.index');
    Route::get('/training-completed', [VolunteerTrainingCompletedController::class, 'index'])->name('training-completed.index');
});

// Admin (role:Admin)
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [VolunteerProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [VolunteerProfileController::class, 'edit'])->name('profile.edit');
    Route::match(['put', 'patch'], '/profile', [VolunteerProfileController::class, 'update'])->name('profile.update');
    Route::get('/password/change', [ChangePasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [ChangePasswordController::class, 'change'])->name('password.change.post');
    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::post('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::resource('roles', AdminRoleController::class)->except(['show']);
    Route::resource('permissions', AdminPermissionController::class)->except(['show']);
    Route::resource('trainings', AdminTrainingController::class)->except(['show']);
    Route::resource('forms', AdminFormController::class)->except(['show']);
    Route::get('volunteer-registrations', [AdminVolunteerApplicationController::class, 'index'])->name('volunteer-registrations.index');
    Route::get('volunteer-registrations/{volunteer_application}', [AdminVolunteerApplicationController::class, 'show'])->name('volunteer-registrations.show');
    Route::resource('form-submissions', AdminFormSubmissionController::class);
    Route::post('form-submissions/{form_submission}/admin-signature', [AdminFormSubmissionController::class, 'uploadAdminSignature'])->name('form-submissions.admin-signature');
    Route::get('training-completed', [AdminTrainingCompletedController::class, 'index'])->name('training-completed.index');
    Route::post('certificates/{certificate}/approve', [AdminCertificateController::class, 'approve'])->name('certificates.approve');
    Route::post('certificates/{certificate}/reject', [AdminCertificateController::class, 'reject'])->name('certificates.reject');
    Route::get('attendance', [AdminAttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/{training}/edit', [AdminAttendanceController::class, 'edit'])->name('attendance.edit');
    Route::put('attendance/{training}', [AdminAttendanceController::class, 'update'])->name('attendance.update');
});
