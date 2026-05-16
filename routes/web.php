<?php

use App\Http\Controllers\AccountantController;
use App\Http\Controllers\AdmissionMessageController;
use App\Http\Controllers\BursarController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StaffAuthController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\StudentAuthController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'aboutOverview'])->name('about');
Route::get('/about/overview', [PageController::class, 'aboutOverview'])->name('about.overview');
Route::get('/about/campus', [PageController::class, 'aboutCampus'])->name('about.campus');
Route::get('/about/mission-values', [PageController::class, 'missionVision'])->name('about.mission');
Route::get('/about/history', [PageController::class, 'history'])->name('about.history');
Route::get('/about/courses', [PageController::class, 'aboutCourses'])->name('about.courses');
Route::get('/about/chancellor', [PageController::class, 'chancellor'])->name('about.chancellor');
Route::get('/about/vice-chancellor', [PageController::class, 'viceChancellor'])->name('about.vice-chancellor');
Route::get('/about/secretary-warden', [PageController::class, 'secretaryWarden'])->name('about.secretary-warden');
Route::get('/about/library', [PageController::class, 'library'])->name('about.library');
Route::get('/about/examination', [PageController::class, 'examination'])->name('college.examination');
Route::get('/about/workshop', [PageController::class, 'workshop'])->name('about.workshop');
Route::get('/admission/apply', [PageController::class, 'admissionApply'])->name('admission.apply');
Route::get('/admission/how-to-apply', [PageController::class, 'howToApply'])->name('admission.how-to-apply');
Route::get('/admission/fees', [PageController::class, 'studentFees'])->name('admission.fees');
Route::get('/programs', [PageController::class, 'programs'])->name('programs');
Route::get('/facilities', [PageController::class, 'facilities'])->name('facilities');
Route::get('/campus-service', [PageController::class, 'campusService'])->name('campus-service');
Route::get('/registration/print', [RegistrationController::class, 'printForm'])->name('registration.print');
Route::get('/registration/{registration}/download', [RegistrationController::class, 'printForm'])->name('registration.download');

// Student Auth Routes
Route::get('/student/auth', [StudentAuthController::class, 'showAuth'])->name('student.auth');
Route::post('/student/register', [StudentAuthController::class, 'register'])->name('student.registration.submit');
Route::post('/student/login', [StudentAuthController::class, 'login'])->name('student.login.submit');
Route::post('/student/logout', [StudentAuthController::class, 'logout'])->name('student.logout');

// Protected Student Routes - Only authenticated students can access
Route::middleware('student.auth')->group(function () {
    Route::get('/student-dashboard', [PageController::class, 'studentDashboard'])->name('student.dashboard');
    Route::post('/registration', [RegistrationController::class, 'store'])->name('registration.store');
    Route::post('/student/messages/{registration}', [AdmissionMessageController::class, 'storeStudent'])->name('student.messages.store');

    // Student Dashboard Features
    Route::get('/student/profile', [PageController::class, 'studentProfile'])->name('student.profile');
    Route::get('/student/academic', [PageController::class, 'studentAcademic'])->name('student.academic');
    Route::get('/student/courses', [PageController::class, 'studentCourses'])->name('student.courses');
    Route::get('/student/assignments', [PageController::class, 'studentAssignments'])->name('student.assignments');
    Route::get('/student/timetable', [PageController::class, 'studentTimetable'])->name('student.timetable');
    Route::get('/student/notices', [PageController::class, 'studentNotices'])->name('student.notices');
    Route::get('/student/fees', [PageController::class, 'studentFeesPayment'])->name('student.fees');
    Route::post('/student/fees/request-invoice', [PageController::class, 'requestInvoice'])->name('student.fees.request-invoice');
    Route::get('/student/invoice/{invoice}/download', [PageController::class, 'downloadInvoice'])->name('student.invoice.download');
    Route::get('/student/results', [PageController::class, 'studentResults'])->name('student.results');
    Route::get('/student/events', [PageController::class, 'studentEvents'])->name('student.events');
    Route::get('/student/messages', [PageController::class, 'studentMessages'])->name('student.messages');
    Route::get('/student/notifications', [PageController::class, 'studentNotifications'])->name('student.notifications');
    Route::get('/student/documents', [PageController::class, 'studentDocuments'])->name('student.documents');
    Route::get('/student/exams', [PageController::class, 'studentExams'])->name('student.exams');
    Route::get('/student/library', [PageController::class, 'studentLibrary'])->name('student.library');
    Route::get('/student/settings', [PageController::class, 'studentSettings'])->name('student.settings');
});

// Staff Authentication Routes (Public)
Route::prefix('staff')->group(function () {
    Route::get('/login', [StaffAuthController::class, 'showLogin'])->name('staff.login');
    Route::post('/login', [StaffAuthController::class, 'login'])->name('staff.login.submit');
});

// Staff Protected Routes - All authenticated staff can access basic dashboard
Route::middleware('staff')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\StaffDashboardController::class, 'index'])->name('staff.dashboard');
    Route::post('/logout', [StaffAuthController::class, 'logout'])->name('staff.logout');

    // Internal Staff Mail
    Route::get('/mail', [\App\Http\Controllers\StaffMailController::class, 'index'])->name('staff.mail.index');
    Route::post('/mail', [\App\Http\Controllers\StaffMailController::class, 'store'])->name('staff.mail.store');
    Route::post('/mail/{id}/read', [\App\Http\Controllers\StaffMailController::class, 'markAsRead'])->name('staff.mail.read');
    Route::delete('/mail/{id}', [\App\Http\Controllers\StaffMailController::class, 'delete'])->name('staff.mail.delete');

    // Shared Referred Queries (Accessible to all staff)
    Route::get('/referred/queries', [StaffDashboardController::class, 'referredQueries'])->name('staff.referred.queries');
    Route::get('/referred/query/{id}', [StaffDashboardController::class, 'referredQueryDetail'])->name('staff.referred.query.detail');
    Route::post('/referred/query/{id}/resolve', [StaffDashboardController::class, 'resolveReferredQuery'])->name('staff.referred.query.resolve');
});

// Admission & Admin Routes
Route::middleware('staff.role:admin,admission')->group(function () {
    Route::get('/admission', [StaffDashboardController::class, 'admissionSuite'])->name('staff.admission.suite');
});

// Admin Only Routes (Full Access)
Route::middleware('staff.role:admin')->group(function () {
    Route::delete('/registrations/{id}', [StaffDashboardController::class, 'deleteRegistration'])->name('staff.registration.delete');
    Route::get('/export', [StaffDashboardController::class, 'exportRegistrations'])->name('staff.registrations.export');

    // Categories routes
    Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'index'])->name('staff.categories.index');
    Route::get('/categories/create', [\App\Http\Controllers\CategoryController::class, 'create'])->name('staff.categories.create');
    Route::post('/categories', [\App\Http\Controllers\CategoryController::class, 'store'])->name('staff.categories.store');
    Route::get('/categories/{id}/edit', [\App\Http\Controllers\CategoryController::class, 'edit'])->name('staff.categories.edit');
    Route::put('/categories/{id}', [\App\Http\Controllers\CategoryController::class, 'update'])->name('staff.categories.update');
    Route::delete('/categories/{id}', [\App\Http\Controllers\CategoryController::class, 'destroy'])->name('staff.categories.destroy');
    Route::post('/categories/{id}/toggle', [\App\Http\Controllers\CategoryController::class, 'toggleStatus'])->name('staff.categories.toggle');

    // Courses routes
    Route::get('/courses', [\App\Http\Controllers\CourseController::class, 'index'])->name('staff.courses.index');
    Route::get('/courses/create', [\App\Http\Controllers\CourseController::class, 'create'])->name('staff.courses.create');
    Route::post('/courses', [\App\Http\Controllers\CourseController::class, 'store'])->name('staff.courses.store');
    Route::get('/courses/{id}/edit', [\App\Http\Controllers\CourseController::class, 'edit'])->name('staff.courses.edit');
    Route::put('/courses/{id}', [\App\Http\Controllers\CourseController::class, 'update'])->name('staff.courses.update');
    Route::delete('/courses/{id}', [\App\Http\Controllers\CourseController::class, 'destroy'])->name('staff.courses.destroy');
    Route::post('/courses/{id}/toggle', [\App\Http\Controllers\CourseController::class, 'toggleStatus'])->name('staff.courses.toggle');
});

// News/Announcements routes (admin and secretary)
Route::middleware('staff.role:admin,secretary')->group(function () {
    Route::get('/news', [\App\Http\Controllers\NewsController::class, 'index'])->name('staff.news.index');
    Route::get('/news/create', [\App\Http\Controllers\NewsController::class, 'create'])->name('staff.news.create');
    Route::post('/news', [\App\Http\Controllers\NewsController::class, 'store'])->name('staff.news.store');
    Route::get('/news/{id}/edit', [\App\Http\Controllers\NewsController::class, 'edit'])->name('staff.news.edit');
    Route::put('/news/{id}', [\App\Http\Controllers\NewsController::class, 'update'])->name('staff.news.update');
    Route::delete('/news/{id}', [\App\Http\Controllers\NewsController::class, 'destroy'])->name('staff.news.destroy');
    Route::post('/news/{id}/toggle', [\App\Http\Controllers\NewsController::class, 'toggleStatus'])->name('staff.news.toggle');
});

// Secretary Office Routes
Route::middleware('staff.role:admin,secretary')->group(function () {
    Route::get('/secretary', [\App\Http\Controllers\SecretaryController::class, 'dashboard'])->name('staff.secretary.dashboard');
    Route::get('/secretary/students', [\App\Http\Controllers\SecretaryController::class, 'students'])->name('staff.secretary.students');
    Route::get('/secretary/student/{id}', [\App\Http\Controllers\SecretaryController::class, 'viewStudent'])->name('staff.secretary.student.view');
    Route::put('/secretary/student/{id}', [\App\Http\Controllers\SecretaryController::class, 'updateStudent'])->name('staff.secretary.student.update');
    Route::get('/secretary/admissions', [\App\Http\Controllers\SecretaryController::class, 'admissions'])->name('staff.secretary.admissions');
    Route::post('/secretary/admission/{id}/approve', [\App\Http\Controllers\SecretaryController::class, 'approveStudent'])->name('staff.secretary.admission.approve');
    Route::post('/secretary/admission/{id}/reject', [\App\Http\Controllers\SecretaryController::class, 'rejectStudent'])->name('staff.secretary.admission.reject');
    Route::get('/secretary/documents', [\App\Http\Controllers\SecretaryController::class, 'documents'])->name('staff.secretary.documents');
    Route::post('/secretary/document/{studentId}/upload', [\App\Http\Controllers\SecretaryController::class, 'uploadDocument'])->name('staff.secretary.document.upload');
    Route::get('/secretary/appointments', [\App\Http\Controllers\SecretaryController::class, 'appointments'])->name('staff.secretary.appointments');
    Route::post('/secretary/appointment', [\App\Http\Controllers\SecretaryController::class, 'createAppointment'])->name('staff.secretary.appointment.create');
    Route::get('/secretary/requests', [\App\Http\Controllers\SecretaryController::class, 'requests'])->name('staff.secretary.requests');
    Route::post('/secretary/request/{id}/process', [\App\Http\Controllers\SecretaryController::class, 'processRequest'])->name('staff.secretary.request.process');
    Route::get('/secretary/reports', [\App\Http\Controllers\SecretaryController::class, 'reports'])->name('staff.secretary.reports');
    Route::get('/secretary/report/export', [\App\Http\Controllers\SecretaryController::class, 'exportReport'])->name('staff.secretary.report.export');
    Route::get('/secretary/notifications', [\App\Http\Controllers\SecretaryController::class, 'notifications'])->name('staff.secretary.notifications');
    Route::get('/secretary/search', [\App\Http\Controllers\SecretaryController::class, 'search'])->name('staff.secretary.search');
     Route::get('/secretary/staff', [\App\Http\Controllers\SecretaryController::class, 'staffMembers'])->name('staff.secretary.staff');
    
    // Announcements
    Route::get('/secretary/announcements', [\App\Http\Controllers\SecretaryController::class, 'announcements'])->name('staff.secretary.announcements');
    Route::post('/secretary/announcements', [\App\Http\Controllers\SecretaryController::class, 'storeAnnouncement'])->name('staff.secretary.announcements.store');
    Route::post('/secretary/announcements/{id}/toggle', [\App\Http\Controllers\SecretaryController::class, 'toggleAnnouncement'])->name('staff.secretary.announcements.toggle');
    Route::put('/secretary/announcements/{id}', [\App\Http\Controllers\SecretaryController::class, 'updateAnnouncement'])->name('staff.secretary.announcements.update');
    Route::delete('/secretary/announcements/{id}', [\App\Http\Controllers\SecretaryController::class, 'deleteAnnouncement'])->name('staff.secretary.announcements.delete');
    
    // Council Decisions
    Route::get('/secretary/council-decisions', [\App\Http\Controllers\SecretaryController::class, 'councilDecisions'])->name('staff.secretary.council-decisions');
    Route::post('/secretary/council-decisions', [\App\Http\Controllers\SecretaryController::class, 'storeCouncilDecision'])->name('staff.secretary.council-decisions.store');
    Route::delete('/secretary/council-decisions/{id}', [\App\Http\Controllers\SecretaryController::class, 'deleteCouncilDecision'])->name('staff.secretary.council-decisions.delete');
});

// Chancellor & Vice Chancellor Routes
Route::middleware('staff.role:admin,chancellor,vice_chancellor')->group(function () {
    Route::get('/chancellor', [\App\Http\Controllers\ChancellorController::class, 'dashboard'])->name('staff.chancellor.dashboard');
    Route::post('/chancellor/approve/{id}', [\App\Http\Controllers\ChancellorController::class, 'approve'])->name('staff.chancellor.approve');
    Route::post('/chancellor/reject/{id}', [\App\Http\Controllers\ChancellorController::class, 'reject'])->name('staff.chancellor.reject');
    
    // Council Decision Actions (Shared between Chancellor and VC if needed, but I'll add them here)
    Route::post('/governance/council-decisions/{id}/approve', [\App\Http\Controllers\ChancellorController::class, 'approveCouncilDecision'])->name('staff.governance.decisions.approve');
    Route::post('/governance/council-decisions/{id}/reject', [\App\Http\Controllers\ChancellorController::class, 'rejectCouncilDecision'])->name('staff.governance.decisions.reject');
    
    // Policy Actions
    Route::post('/governance/policies/{id}/approve', [\App\Http\Controllers\ChancellorController::class, 'approvePolicy'])->name('staff.governance.policies.approve');
    Route::post('/governance/policies/{id}/reject', [\App\Http\Controllers\ChancellorController::class, 'rejectPolicy'])->name('staff.governance.policies.reject');
});

// Admin Only Routes
Route::middleware('staff.role:admin')->group(function () {
    // Settings routes
    Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('staff.settings.index');
    Route::get('/settings/{group}/edit', [\App\Http\Controllers\SettingsController::class, 'edit'])->name('staff.settings.edit');
    Route::put('/settings/{group}', [\App\Http\Controllers\SettingsController::class, 'update'])->name('staff.settings.update');
    Route::delete('/settings/{id}', [\App\Http\Controllers\SettingsController::class, 'destroy'])->name('staff.settings.destroy');
});

// Admission Staff Routes (admin, admission)
Route::middleware('staff.role:admin,admission')->group(function () {
    Route::get('/registrations', [StaffDashboardController::class, 'registrations'])->name('staff.registrations');
    Route::get('/registrations/{id}', [StaffDashboardController::class, 'viewRegistration'])->name('staff.registration.view');
    Route::post('/registrations/{id}/accept', [StaffDashboardController::class, 'acceptRegistration'])->name('staff.registration.accept');
    Route::post('/registrations/{id}/reject', [StaffDashboardController::class, 'rejectRegistration'])->name('staff.registration.reject');
    Route::post('/registrations/{id}/evaluate', [StaffDashboardController::class, 'evaluateRegistration'])->name('staff.registration.evaluate');
    Route::post('/registrations/{id}/enroll', [StaffDashboardController::class, 'enrollStudent'])->name('staff.registration.enroll');
    Route::post('/documents/{id}/verify', [StaffDashboardController::class, 'verifyDocument'])->name('staff.document.verify');
    Route::post('/documents/{id}/reject', [StaffDashboardController::class, 'rejectDocument'])->name('staff.document.reject');
    Route::post('/registrations/{id}/messages', [AdmissionMessageController::class, 'storeStaff'])->name('staff.messages.store');
    
    // Policy Management (Registrar Role)
    Route::get('/admission/policies', [StaffDashboardController::class, 'policies'])->name('staff.admission.policies');
    Route::post('/admission/policies', [StaffDashboardController::class, 'storePolicy'])->name('staff.admission.policies.store');
    Route::delete('/admission/policies/{id}', [StaffDashboardController::class, 'deletePolicy'])->name('staff.admission.policies.delete');

    // Batch Management
    Route::get('/admission/batches', [StaffDashboardController::class, 'batches'])->name('staff.admission.batches');
    Route::post('/batches', [StaffDashboardController::class, 'storeBatch'])->name('staff.admission.batches.store');
    Route::patch('/batches/{id}/toggle', [StaffDashboardController::class, 'toggleBatch'])->name('staff.admission.batches.toggle');
    Route::delete('/batches/{id}', [StaffDashboardController::class, 'deleteBatch'])->name('staff.admission.batches.delete');

    // Teacher Management (Admission side)
    Route::get('/teachers', [StaffDashboardController::class, 'teachers'])->name('staff.admission.teachers.index');
    Route::get('/teachers/create', [StaffDashboardController::class, 'createTeacher'])->name('staff.admission.teachers.create');
    Route::post('/teachers', [StaffDashboardController::class, 'storeTeacher'])->name('staff.admission.teachers.store');

    // Staff Management – all roles (Admission + Admin)
    Route::get('/staff', [StaffDashboardController::class, 'staffList'])->name('staff.admission.staff.index');
    Route::get('/staff/create', [StaffDashboardController::class, 'staffCreate'])->name('staff.admission.staff.create');
    Route::post('/staff', [StaffDashboardController::class, 'staffStore'])->name('staff.admission.staff.store');
    
    Route::get('/admission/queries', [StaffDashboardController::class, 'admissionQueries'])->name('staff.admission.queries');

    Route::post('/admission/toggle-window', [StaffDashboardController::class, 'toggleRegistrationWindow'])->name('staff.admission.toggle-window');
});

// Accountant & Bursar Office Routes (admin, accountant, bursar)
Route::middleware('staff.role:admin,accountant,bursar')->group(function () {
    Route::get('/accountant/dashboard', [AccountantController::class, 'dashboard'])->name('staff.accountant.dashboard');
    Route::get('/accountant/ledger', [AccountantController::class, 'ledger'])->name('staff.accountant.ledger');
    Route::get('/accountant/fees', [AccountantController::class, 'fees'])->name('staff.accountant.fees');
    Route::post('/accountant/fees/{course}/update', [AccountantController::class, 'updateFees'])->name('staff.accountant.fees.update');
    Route::get('/accountant/students', [AccountantController::class, 'students'])->name('staff.accountant.students');

// Invoice Management
     Route::post('/accountant/invoice/{invoice}/approve', [AccountantController::class, 'approveInvoice'])->name('staff.accountant.invoice.approve');
     Route::post('/accountant/invoice/{invoice}/paid', [AccountantController::class, 'markAsPaid'])->name('staff.accountant.invoice.paid');
     Route::get('/accountant/invoice/{invoice}/receipt', [AccountantController::class, 'generateReceipt'])->name('staff.accountant.invoice.receipt');
     Route::post('/accountant/students/{student}/collect-payment', [AccountantController::class, 'collectPaymentFromStudent'])->name('staff.accountant.invoice.paid-by-student');

    // Bursar Office Routes
    Route::get('/bursar', [BursarController::class, 'index'])->name('staff.bursar.index');
    Route::get('/bursar/create', [BursarController::class, 'create'])->name('staff.bursar.create');
    Route::post('/bursar/store', [BursarController::class, 'store'])->name('staff.bursar.store');
    Route::get('/bursar/invoices', [BursarController::class, 'invoiceRequests'])->name('staff.bursar.invoices');
    Route::post('/bursar/invoice/{invoice}/approve', [BursarController::class, 'approveInvoice'])->name('staff.bursar.invoice.approve');
    Route::post('/bursar/invoice/{invoice}/reject', [BursarController::class, 'rejectInvoice'])->name('staff.bursar.invoice.reject');
    Route::post('/bursar/invoice/{invoice}/paid', [BursarController::class, 'markAsPaid'])->name('staff.bursar.invoice.paid');
});

// Examination Officer Routes (admin, examination_officer)
Route::middleware('staff.role:admin,examination_officer')->group(function () {
    Route::get('/examination-officer', [\App\Http\Controllers\ExaminationOfficerController::class, 'dashboard'])->name('staff.exam.dashboard');
    
    // Exam Management
    Route::get('/exam/manage', [\App\Http\Controllers\ExamManagementController::class, 'index'])->name('staff.exam.manage');
    Route::get('/exam/create', [\App\Http\Controllers\ExamManagementController::class, 'create'])->name('staff.exam.create');
    Route::post('/exam', [\App\Http\Controllers\ExamManagementController::class, 'store'])->name('staff.exam.store');
    Route::get('/exam/{id}/edit', [\App\Http\Controllers\ExamManagementController::class, 'edit'])->name('staff.exam.edit');
    Route::put('/exam/{id}', [\App\Http\Controllers\ExamManagementController::class, 'update'])->name('staff.exam.update');
    Route::delete('/exam/{id}', [\App\Http\Controllers\ExamManagementController::class, 'destroy'])->name('staff.exam.destroy');
    Route::post('/exam/{id}/publish', [\App\Http\Controllers\ExamManagementController::class, 'publish'])->name('staff.exam.publish');
    Route::post('/exam/{id}/cancel', [\App\Http\Controllers\ExamManagementController::class, 'cancel'])->name('staff.exam.cancel');
    
    // Exam Timetable & Scheduling
    Route::get('/exam/timetable', [\App\Http\Controllers\ExamManagementController::class, 'timetable'])->name('staff.exam.timetable');
    Route::get('/exam/schedule/create', [\App\Http\Controllers\ExamManagementController::class, 'createSchedule'])->name('staff.exam.schedule.create');
    Route::post('/exam/schedule', [\App\Http\Controllers\ExamManagementController::class, 'storeSchedule'])->name('staff.exam.schedule.store');
    Route::get('/exam/schedule/{id}/edit', [\App\Http\Controllers\ExamManagementController::class, 'editSchedule'])->name('staff.exam.schedule.edit');
    Route::put('/exam/schedule/{id}', [\App\Http\Controllers\ExamManagementController::class, 'updateSchedule'])->name('staff.exam.schedule.update');
    Route::delete('/exam/schedule/{id}', [\App\Http\Controllers\ExamManagementController::class, 'deleteSchedule'])->name('staff.exam.schedule.delete');
    Route::delete('/exam/{exam_id}/clear', [\App\Http\Controllers\ExamManagementController::class, 'clearTimetable'])->name('staff.exam.clear_timetable');
    Route::post('/exam/schedule/auto-generate', [\App\Http\Controllers\ExamManagementController::class, 'autoGenerateExams'])->name('staff.exam.schedule.auto_generate');
    
    // Venues
    Route::get('/exam/venues', [\App\Http\Controllers\ExamManagementController::class, 'venues'])->name('staff.exam.venues');
    Route::post('/exam/venues', [\App\Http\Controllers\ExamManagementController::class, 'storeVenue'])->name('staff.exam.venues.store');

    // Teaching Timetable
    Route::get('/exam/teaching-timetable', [\App\Http\Controllers\ExamManagementController::class, 'teachingTimetable'])->name('staff.exam.teaching.timetable');
    Route::get('/exam/teaching-timetable/create', [\App\Http\Controllers\ExamManagementController::class, 'createTeachingSchedule'])->name('staff.exam.teaching.create');
    Route::post('/exam/teaching-timetable', [\App\Http\Controllers\ExamManagementController::class, 'storeTeachingSchedule'])->name('staff.exam.teaching.store');
    Route::get('/exam/teaching-timetable/{id}/edit', [\App\Http\Controllers\ExamManagementController::class, 'editTeachingSchedule'])->name('staff.exam.teaching.edit');
    Route::put('/exam/teaching-timetable/{id}', [\App\Http\Controllers\ExamManagementController::class, 'updateTeachingSchedule'])->name('staff.exam.teaching.update');
    Route::post('/teaching/auto-generate', [\App\Http\Controllers\ExamManagementController::class, 'autoGenerateTeaching'])->name('staff.exam.teaching.auto_generate');
    Route::delete('/teaching/clear', [\App\Http\Controllers\ExamManagementController::class, 'clearTeachingTimetable'])->name('staff.exam.teaching.clear');
    Route::delete('/teaching/{id}', [\App\Http\Controllers\ExamManagementController::class, 'deleteTeachingSchedule'])->name('staff.exam.teaching.delete');

    // Results Management
    Route::get('/exam/results', [\App\Http\Controllers\ResultsManagementController::class, 'index'])->name('staff.exam.results');
    Route::get('/exam/results/upload', [\App\Http\Controllers\ResultsManagementController::class, 'uploadForm'])->name('staff.exam.results.upload');
    Route::post('/exam/results/upload', [\App\Http\Controllers\ResultsManagementController::class, 'upload'])->name('staff.exam.results.store');
    Route::get('/exam/results/student', [\App\Http\Controllers\ResultsManagementController::class, 'studentResultsForm'])->name('staff.exam.results.student');
    Route::post('/exam/results/student/fetch', [\App\Http\Controllers\ResultsManagementController::class, 'fetchStudentStudies'])->name('staff.exam.results.student.fetch');
    Route::post('/exam/results/student/store', [\App\Http\Controllers\ResultsManagementController::class, 'storeStudentResults'])->name('staff.exam.results.student.store');
    Route::post('/exam/results/{id}/approve', [\App\Http\Controllers\ResultsManagementController::class, 'approve'])->name('staff.exam.results.approve');
    Route::post('/exam/results/{id}/reject', [\App\Http\Controllers\ResultsManagementController::class, 'reject'])->name('staff.exam.results.reject');
    Route::get('/exam/transcript/{student_id}', [\App\Http\Controllers\ResultsManagementController::class, 'generateTranscript'])->name('staff.exam.transcript');
    
    // Analytics
    Route::get('/exam/analytics', [\App\Http\Controllers\ExamAnalyticsController::class, 'index'])->name('staff.exam.analytics');
    
    // Misconduct
    Route::get('/exam/misconduct', [\App\Http\Controllers\MisconductController::class, 'index'])->name('staff.exam.misconduct');
    Route::post('/exam/misconduct', [\App\Http\Controllers\MisconductController::class, 'store'])->name('staff.exam.misconduct.store');
    Route::put('/exam/misconduct/{id}', [\App\Http\Controllers\MisconductController::class, 'update'])->name('staff.exam.misconduct.update');
    
    // Reports & Exports
    Route::get('/exam/reports', [\App\Http\Controllers\ExaminationOfficerController::class, 'reports'])->name('staff.exam.reports');
    Route::get('/exam/reports/export/{type}', [\App\Http\Controllers\ExaminationOfficerController::class, 'export'])->name('staff.exam.reports.export');

    // Teacher Management
    Route::get('/exam/teachers', [\App\Http\Controllers\ExaminationOfficerController::class, 'teachers'])->name('staff.exam.teachers.index');
    Route::get('/exam/teachers/create', [\App\Http\Controllers\ExaminationOfficerController::class, 'createTeacher'])->name('staff.exam.teachers.create');
    Route::post('/exam/teachers', [\App\Http\Controllers\ExaminationOfficerController::class, 'storeTeacher'])->name('staff.exam.teachers.store');
});

// Teacher Routes
Route::middleware('staff.role:teacher')->group(function () {
    Route::get('/teacher', [\App\Http\Controllers\TeacherController::class, 'dashboard'])->name('staff.teacher.dashboard');
    Route::get('/teacher/students', [\App\Http\Controllers\TeacherController::class, 'students'])->name('staff.teacher.students');
    Route::get('/teacher/results', [\App\Http\Controllers\TeacherController::class, 'resultsForm'])->name('staff.teacher.results');
    Route::get('/teacher/results/entry', [\App\Http\Controllers\TeacherController::class, 'fetchStudentsForResults'])->name('staff.teacher.results.entry');
    Route::post('/teacher/results', [\App\Http\Controllers\TeacherController::class, 'submitResults'])->name('staff.teacher.results.store');
});

// API Routes (placed in web.php for simplicity in this project structure)
Route::get('/api/courses/{id}/subjects', [\App\Http\Controllers\CourseController::class, 'getSubjects']);
