
<?php

require_once __DIR__ . '/../core/controller.php';

class ModuleController extends Controller
{
    public function index()
    {
        if (empty($_SESSION['admin'])) {
            $this->redirect('login');
        }

        $route = trim($_GET['route'] ?? '');

        $modules = [

            'teachers' => [
                'title' => 'Data Guru / Dosen',
                'icon' => '👨‍🏫',
                'description' => 'Pengelolaan data tenaga pendidik.'
            ],

            'classes' => [
                'title' => 'Manajemen Kelas',
                'icon' => '🏫',
                'description' => 'Pengelolaan kelas dan rombongan belajar.'
            ],

            'academic' => [
                'title' => 'Akademik',
                'icon' => '📚',
                'description' => 'Pengelolaan kegiatan akademik.'
            ],

            'academics' => [
                'title' => 'Akademik',
                'icon' => '📚',
                'description' => 'Pengelolaan kegiatan akademik.'
            ],

            'finance' => [
                'title' => 'Keuangan',
                'icon' => '💰',
                'description' => 'Pengelolaan administrasi keuangan.'
            ],

            'reports' => [
                'title' => 'Laporan',
                'icon' => '📊',
                'description' => 'Laporan administrasi pendidikan.'
            ],

            'institution' => [
                'title' => 'Edit Profil Sekolah',
                'icon' => '🏫',
                'description' => 'Pengaturan profil institusi.'
            ],

            'institution/edit' => [
                'title' => 'Edit Profil Sekolah',
                'icon' => '🏫',
                'description' => 'Pengaturan profil institusi.'
            ],

            'photo' => [
                'title' => 'Edit Foto Profil',
                'icon' => '📷',
                'description' => 'Pengaturan logo institusi.'
            ],

            'institution/photo' => [
                'title' => 'Edit Foto Profil',
                'icon' => '📷',
                'description' => 'Pengaturan logo institusi.'
            ],

            'account' => [
                'title' => 'Pengaturan Akun',
                'icon' => '⚙️',
                'description' => 'Pengaturan akun administrator.'
            ]

        ];

        if (!isset($modules[$route])) {
            http_response_code(404);
            echo 'Modul tidak ditemukan: ' .
                htmlspecialchars($route, ENT_QUOTES, 'UTF-8');
            return;
        }

        $admin = $_SESSION['admin'];

        $institutionName = $admin['institution_name'] ?? 'Institusi Pendidikan';

        $this->view('modules/index', [

            'module' => $modules[$route],

            'title' => $modules[$route]['title'],

            'icon' => $modules[$route]['icon'],

            'description' => $modules[$route]['description'],

            'institution' => $institutionName,

            'institutionName' => $institutionName

        ]);
    }
}
