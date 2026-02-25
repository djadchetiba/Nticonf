<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ReviewAssignmentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\UserController;


// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

// Search (public)
Route::get('/search', [SearchController::class, 'search']);
Route::get('/search/events', [SearchController::class, 'searchEvents']);
Route::get('/search/users', [SearchController::class, 'searchUsers']);

// Public events
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}', [EventController::class, 'show']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/organizer', [DashboardController::class, 'organizerDashboard']);
    Route::get('/dashboard/reviewer', [DashboardController::class, 'reviewerDashboard']);
    
    // Events (protected)
    Route::post('/events', [EventController::class, 'store']);
    Route::put('/events/{id}', [EventController::class, 'update']);
    Route::delete('/events/{id}', [EventController::class, 'destroy']);
    Route::get('/my-events', [EventController::class, 'myEvents']);
    
    // Event-specific routes
    Route::prefix('events/{eventId}')->group(function () {
        // Submissions
        Route::get('/submissions', [SubmissionController::class, 'index']);
        Route::post('/submissions', [SubmissionController::class, 'store']);
        
        // Registrations
        Route::get('/registrations', [RegistrationController::class, 'index']);
        Route::post('/register', [RegistrationController::class, 'store']);
        
        // Committee
        Route::get('/committee', [CommitteeController::class, 'index']);
        Route::post('/committee', [CommitteeController::class, 'store']);
        
        // Sessions
        Route::get('/sessions', [SessionController::class, 'index']);
        Route::post('/sessions', [SessionController::class, 'store']);
        
        // Polls
        Route::get('/polls', [PollController::class, 'index']);
        Route::post('/polls', [PollController::class, 'store']);
        
        // Statistics
        Route::get('/statistics', [StatisticsController::class, 'show']);
        Route::post('/statistics/generate', [StatisticsController::class, 'generate']);
    });
    
    // Submissions
    Route::get('/submissions/my', [SubmissionController::class, 'mySubmissions']);
    Route::get('/submissions/{id}', [SubmissionController::class, 'show']);
    Route::put('/submissions/{id}', [SubmissionController::class, 'update']);
    Route::delete('/submissions/{id}', [SubmissionController::class, 'destroy']);
    Route::put('/submissions/{id}/status', [SubmissionController::class, 'updateStatus']);
    
    // Evaluations
    Route::get('/evaluations/my', [EvaluationController::class, 'myEvaluations']);
    Route::post('/submissions/{submission}/evaluate', [EvaluationController::class, 'evaluate']);
    Route::put('/evaluations/{evaluation}', [EvaluationController::class, 'update']);
    Route::get('/submissions/{submission}/evaluations', [EvaluationController::class, 'submissionEvaluations']);
    Route::get('/submissions/{submission}/report', [EvaluationController::class, 'generateReport']);
    
    // Registrations
    Route::get('/registrations/my', [RegistrationController::class, 'myRegistrations']);
    Route::put('/registrations/{id}', [RegistrationController::class, 'update']);
    Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy']);
    Route::put('/registrations/{id}/payment', [RegistrationController::class, 'updatePaymentStatus']);
    Route::post('/registrations/{id}/badge', [RegistrationController::class, 'generateBadge']);
    
    // Committee
    Route::get('/committee/my', [CommitteeController::class, 'myCommittees']);
    Route::put('/committee/{id}', [CommitteeController::class, 'update']);
    Route::delete('/committee/{id}', [CommitteeController::class, 'destroy']);
    
    // Sessions
    Route::get('/sessions/{id}', [SessionController::class, 'show']);
    Route::put('/sessions/{id}', [SessionController::class, 'update']);
    Route::delete('/sessions/{id}', [SessionController::class, 'destroy']);
    Route::post('/sessions/{id}/assign', [SessionController::class, 'assignSubmissions']);
    
    // Questions
    Route::get('/sessions/{sessionId}/questions', [QuestionController::class, 'index']);
    Route::post('/questions', [QuestionController::class, 'store']);
    Route::post('/questions/{id}/vote', [QuestionController::class, 'vote']);
    Route::put('/questions/{id}/answered', [QuestionController::class, 'markAsAnswered']);
    Route::delete('/questions/{id}', [QuestionController::class, 'destroy']);
    
    // Polls
    Route::get('/polls/{id}', [PollController::class, 'show']);
    Route::put('/polls/{id}', [PollController::class, 'update']);
    Route::delete('/polls/{id}', [PollController::class, 'destroy']);
    Route::post('/polls/{id}/respond', [PollController::class, 'respond']);
    Route::get('/polls/{id}/results', [PollController::class, 'results']);
    
    // Messages
    Route::get('/messages/inbox', [MessageController::class, 'inbox']);
    Route::get('/messages/sent', [MessageController::class, 'sent']);
    Route::get('/messages/{id}', [MessageController::class, 'show']);
    Route::post('/messages', [MessageController::class, 'store']);
    Route::put('/messages/{id}/read', [MessageController::class, 'markAsRead']);
    Route::post('/messages/mark-all-read', [MessageController::class, 'markAllAsRead']);
    Route::delete('/messages/{id}', [MessageController::class, 'destroy']);
    Route::get('/messages/unread/count', [MessageController::class, 'unreadCount']);
    
    // Review Assignments
    Route::get('/events/{eventId}/review-assignments', [ReviewAssignmentController::class, 'index']);
    Route::post('/review-assignments', [ReviewAssignmentController::class, 'store']);
    Route::get('/review-assignments/my', [ReviewAssignmentController::class, 'myAssignments']);
    Route::delete('/review-assignments/{id}', [ReviewAssignmentController::class, 'destroy']);
    
    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::get('/submissions/{submissionId}/reviews', [ReviewController::class, 'getSubmissionReviews']);
    
    // Certificates
    Route::post('/certificates/generate', [CertificateController::class, 'generate']);
    Route::get('/certificates/my', [CertificateController::class, 'myCertificates']);
    Route::get('/certificates/{id}/download', [CertificateController::class, 'download']);
    Route::post('/events/{eventId}/generate-certificates', [CertificateController::class, 'generateForEvent']);
    
    // Roles (Admin only)
    Route::middleware('admin')->group(function () {
        Route::get('/roles', [RoleController::class, 'index']);
        Route::get('/roles/{id}', [RoleController::class, 'show']);
        Route::post('/roles', [RoleController::class, 'store']);
        Route::put('/roles/{id}', [RoleController::class, 'update']);
        Route::delete('/roles/{id}', [RoleController::class, 'destroy']);
        
        // Statistics (Admin)
        Route::get('/statistics/dashboard', [StatisticsController::class, 'dashboard']);
        Route::get('/statistics/summary', [StatisticsController::class, 'summary']);
    });

    // Users (profile)
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users/{id}', [UserController::class, 'update']);
});
