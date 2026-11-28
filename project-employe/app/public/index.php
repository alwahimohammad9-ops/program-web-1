<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/model.php';
require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../core/router.php';

require_once __DIR__ . '/../models/student.php';
require_once __DIR__ . '/../models/teacher.php';
require_once __DIR__ . '/../models/classroom.php';

require_once __DIR__ . '/../controller/logincontroller.php';
require_once __DIR__ . '/../controller/registrationcontroller.php';
require_once __DIR__ . '/../controller/teacherapprovalcontroller.php';
require_once __DIR__ . '/../controller/studentcontroller.php';
require_once __DIR__ . '/../controller/teachercontroller.php';
require_once __DIR__ . '/../controller/classcontroller.php';
require_once __DIR__ . '/../controller/dashboardcontroller.php';
require_once __DIR__ . '/../controller/modulecontroller.php';
require_once __DIR__ . '/../controller/academiccontroller.php';
require_once __DIR__ . '/../controller/financecontroller.php';
require_once __DIR__ . '/../controller/institutioncontroller.php';
require_once __DIR__ . '/../controller/reportcontroller.php';
require_once __DIR__ . '/../controller/teacherportalcontroller.php';

$router = new Router();

$router->get('/', [
    LoginController::class, 'index'
]);

$router->get('/login', [
    LoginController::class, 'index'
]);

$router->post('/login/authenticate', [
    LoginController::class, 'authenticate'
]);

$router->get('/logout', [
    LoginController::class, 'logout'
]);

$router->get('/register', [
    RegistrationController::class, 'index'
]);

$router->post('/register/store', [
    RegistrationController::class, 'store'
]);

$router->get('/dashboard', [
    DashboardController::class, 'index'
]);

$router->get('/teacher-portal', [
    TeacherPortalController::class, 'teacher'
]);

// ROUTE PORTAL GURU - ABSENSI GURU DAN SISWA
$router->post('/teacher-portal/check-in', [
    TeacherPortalController::class, 'checkIn'
]);

$router->post('/teacher-portal/check-out', [
    TeacherPortalController::class, 'checkOut'
]);

$router->post('/teacher-portal/attendance/store', [
    TeacherPortalController::class, 'storeStudentAttendance'
]);

$router->get('/lecturer-portal', [
    TeacherPortalController::class, 'lecturer'
]);

$router->get('/teacher-approvals', [
    TeacherApprovalController::class, 'index'
]);

$router->post('/teacher-approvals/approve', [
    TeacherApprovalController::class, 'approve'
]);

$router->post('/teacher-approvals/reject', [
    TeacherApprovalController::class, 'reject'
]);

$router->get('/students', [
    StudentController::class, 'index'
]);

$router->get('/students/create', [
    StudentController::class, 'create'
]);

$router->post('/students', [
    StudentController::class, 'store'
]);

$router->get('/students/edit', [
    StudentController::class, 'edit'
]);

$router->post('/students/update', [
    StudentController::class, 'update'
]);

$router->post('/students/delete', [
    StudentController::class, 'destroy'
]);

$router->get('/teachers', [
    TeacherController::class, 'index'
]);

$router->get('/teachers/create', [
    TeacherController::class, 'create'
]);

$router->post('/teachers', [
    TeacherController::class, 'store'
]);

$router->get('/teachers/edit', [
    TeacherController::class, 'edit'
]);

$router->post('/teachers/update', [
    TeacherController::class, 'update'
]);

$router->post('/teachers/delete', [
    TeacherController::class, 'destroy'
]);

$router->get('/classes', [
    ClassController::class, 'index'
]);

$router->get('/classes/create', [
    ClassController::class, 'create'
]);

$router->post('/classes', [
    ClassController::class, 'store'
]);

$router->get('/classes/edit', [
    ClassController::class, 'edit'
]);

$router->post('/classes/update', [
    ClassController::class, 'update'
]);

$router->post('/classes/delete', [
    ClassController::class, 'destroy'
]);

$router->get('/academic', [
    AcademicController::class, 'index'
]);

$router->get('/academics', [
    AcademicController::class, 'index'
]);

$router->post('/academic/store', [
    AcademicController::class, 'storeSubject'
]);

$router->post('/academic/update', [
    AcademicController::class, 'updateSubject'
]);

$router->post('/academic/delete', [
    AcademicController::class, 'deleteSubject'
]);

$router->post('/academic/record/store', [
    AcademicController::class, 'storeRecord'
]);

$router->post('/academic/record/update', [
    AcademicController::class, 'updateRecord'
]);

$router->post('/academic/record/delete', [
    AcademicController::class, 'deleteRecord'
]);

$router->get('/finance', [
    FinanceController::class, 'index'
]);

$router->post('/finance/transaction/store', [
    FinanceController::class, 'storeTransaction'
]);

$router->post('/finance/transaction/update', [
    FinanceController::class, 'updateTransaction'
]);

$router->post('/finance/transaction/delete', [
    FinanceController::class, 'deleteTransaction'
]);

$router->post('/finance/fee/store', [
    FinanceController::class, 'storeFeeType'
]);

$router->post('/finance/fee/update', [
    FinanceController::class, 'updateFeeType'
]);

$router->post('/finance/fee/delete', [
    FinanceController::class, 'deleteFeeType'
]);

$router->post('/finance/invoice/store', [
    FinanceController::class, 'storeInvoice'
]);

$router->post('/finance/invoice/update', [
    FinanceController::class, 'updateInvoice'
]);

$router->post('/finance/invoice/delete', [
    FinanceController::class, 'deleteInvoice'
]);

$router->post('/finance/payment/store', [
    FinanceController::class, 'storePayment'
]);

$router->post('/finance/payment/update', [
    FinanceController::class, 'updatePayment'
]);

$router->post('/finance/payment/delete', [
    FinanceController::class, 'deletePayment'
]);

$router->get('/reports', [
    ReportController::class, 'index'
]);

$router->get('/institution', [
    InstitutionController::class, 'index'
]);

$router->get('/institution/edit', [
    InstitutionController::class, 'index'
]);

$router->post('/institution/update', [
    InstitutionController::class, 'update'
]);

$router->get('/photo', [
    ModuleController::class, 'index'
]);

$router->get('/institution/photo', [
    ModuleController::class, 'index'
]);

$router->get('/account', [
    ModuleController::class, 'index'
]);

if (isset($_GET['route'])) {
    $path = '/' . trim($_GET['route'], '/');
} else {
    $requestUri = parse_url(
        $_SERVER['REQUEST_URI'],
        PHP_URL_PATH
    );

    $basePath = rtrim(
        dirname($_SERVER['SCRIPT_NAME']),
        '/\\'
    );

    if (
        $basePath !== '' &&
        strpos($requestUri, $basePath) === 0
    ) {
        $requestUri = substr(
            $requestUri,
            strlen($basePath)
        );
    }

    $path = '/' . trim($requestUri, '/');

    if ($path === '//') {
        $path = '/';
    }
}

$protectedRoutes = [
    '/dashboard',

    '/students',
    '/students/create',
    '/students/edit',
    '/students/update',
    '/students/delete',

    '/teachers',
    '/teachers/create',
    '/teachers/edit',
    '/teachers/update',
    '/teachers/delete',

    '/teacher-approvals',
    '/teacher-approvals/approve',
    '/teacher-approvals/reject',

    '/classes',
    '/classes/create',
    '/classes/edit',
    '/classes/update',
    '/classes/delete',

    '/academic',
    '/academics',
    '/academic/store',
    '/academic/update',
    '/academic/delete',
    '/academic/record/store',
    '/academic/record/update',
    '/academic/record/delete',

    '/finance',
    '/finance/transaction/store',
    '/finance/transaction/update',
    '/finance/transaction/delete',
    '/finance/fee/store',
    '/finance/fee/update',
    '/finance/fee/delete',
    '/finance/invoice/store',
    '/finance/invoice/update',
    '/finance/invoice/delete',
    '/finance/payment/store',
    '/finance/payment/update',
    '/finance/payment/delete',

    '/reports',

    '/institution',
    '/institution/edit',
    '/institution/update',
    '/photo',
    '/institution/photo',
    '/account'
];

if (
    in_array($path, $protectedRoutes, true) &&
    empty($_SESSION['admin'])
) {
    $baseUrl = rtrim(
        dirname($_SERVER['SCRIPT_NAME']),
        '/\\'
    );

    header(
        'Location: ' .
        $baseUrl .
        '/index.php?route=login'
    );

    exit;
}

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $path
);
