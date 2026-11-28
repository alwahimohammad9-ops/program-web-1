
<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../core/database.php';

class InstitutionController extends Controller
{
    private const MAX_PHOTO_SIZE = 2097152;

    private const ALLOWED_TYPES = [
        'RA',
        'MD',
        'PAUD',
        'SDI',
        'SDN',
        'MTS',
        'SMP',
        'SMA',
        'SMK',
        'SD',
        'UNIVERSITAS'
    ];

    private function requireAdmin(): int
    {
        if (empty($_SESSION['admin']['institution_id'])) {
            $this->redirect('login');
        }

        return (int) $_SESSION['admin']['institution_id'];
    }

    private function getInstitution(PDO $db, int $id): array
    {
        $stmt = $db->prepare(
            "SELECT *
             FROM institutions
             WHERE id = ?
             LIMIT 1"
        );

        $stmt->execute([$id]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            http_response_code(404);
            die('Data institusi tidak ditemukan.');
        }

        return $data;
    }

    public function index()
    {
        $id = $this->requireAdmin();

        $db = Database::connect();

        $institution = $this->getInstitution($db, $id);

        if (empty($_SESSION['csrf_institution'])) {
            $_SESSION['csrf_institution'] = bin2hex(random_bytes(32));
        }

        $this->view('institution/index', [
            'institution' => $institution,
            'csrfToken' => $_SESSION['csrf_institution']
        ]);
    }

    public function update()
    {
        $id = $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('institution/edit');
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_institution']) ||
            !hash_equals($_SESSION['csrf_institution'], $token)
        ) {
            $this->flash('error', 'Sesi tidak valid. Silakan muat ulang halaman.');
            $this->redirect('institution/edit');
        }

        $name = trim($_POST['institution_name'] ?? '');
        $type = strtoupper(trim($_POST['institution_type'] ?? ''));
        $code = trim($_POST['institution_code'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($name === '' || mb_strlen($name) > 150) {
            $this->flash('error', 'Nama institusi wajib diisi, maksimal 150 karakter.');
            $this->redirect('institution/edit');
        }

        if (!in_array($type, self::ALLOWED_TYPES, true)) {
            $this->flash('error', 'Jenis pendidikan tidak valid.');
            $this->redirect('institution/edit');
        }

        if ($code === '' || mb_strlen($code) > 30) {
            $this->flash('error', 'Kode institusi wajib diisi, maksimal 30 karakter.');
            $this->redirect('institution/edit');
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->flash('error', 'Format email tidak valid.');
            $this->redirect('institution/edit');
        }

        if (mb_strlen($phone) > 30) {
            $this->flash('error', 'Nomor telepon terlalu panjang.');
            $this->redirect('institution/edit');
        }

        $db = Database::connect();
        $current = $this->getInstitution($db, $id);

        $newPhotoPath = null;
        $absoluteNewPhoto = null;

        try {
            if (
                isset($_FILES['profile_photo']) &&
                $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE
            ) {
                $file = $_FILES['profile_photo'];

                if ($file['error'] !== UPLOAD_ERR_OK) {
                    throw new RuntimeException('Foto gagal diunggah.');
                }

                if ($file['size'] > self::MAX_PHOTO_SIZE) {
                    throw new RuntimeException('Ukuran foto maksimal 2 MB.');
                }

                if (!is_uploaded_file($file['tmp_name'])) {
                    throw new RuntimeException('File foto tidak valid.');
                }

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                $extensions = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png'
                ];

                if (
                    !isset($extensions[$mime]) ||
                    getimagesize($file['tmp_name']) === false
                ) {
                    throw new RuntimeException(
                        'Foto harus berformat JPG, JPEG, atau PNG.'
                    );
                }

                $uploadDir = dirname(__DIR__) .
                    '/public/uploads/institutions';

                if (
                    !is_dir($uploadDir) &&
                    !mkdir($uploadDir, 0755, true) &&
                    !is_dir($uploadDir)
                ) {
                    throw new RuntimeException(
                        'Folder penyimpanan foto gagal dibuat.'
                    );
                }

                $fileName = 'institution_' . $id . '_' .
                    bin2hex(random_bytes(12)) . '.' .
                    $extensions[$mime];

                $absoluteNewPhoto = $uploadDir . '/' . $fileName;

                if (!move_uploaded_file(
                    $file['tmp_name'],
                    $absoluteNewPhoto
                )) {
                    throw new RuntimeException(
                        'Foto gagal disimpan ke server.'
                    );
                }

                $newPhotoPath = 'uploads/institutions/' . $fileName;
            }

            if ($newPhotoPath !== null) {
                $sql = "UPDATE institutions SET
                    institution_name = ?,
                    institution_type = ?,
                    institution_code = ?,
                    address = ?,
                    email = ?,
                    phone = ?,
                    profile_photo = ?
                    WHERE id = ?";

                $params = [
                    $name,
                    $type,
                    $code,
                    $address ?: null,
                    $email ?: null,
                    $phone ?: null,
                    $newPhotoPath,
                    $id
                ];
            } else {
                $sql = "UPDATE institutions SET
                    institution_name = ?,
                    institution_type = ?,
                    institution_code = ?,
                    address = ?,
                    email = ?,
                    phone = ?
                    WHERE id = ?";

                $params = [
                    $name,
                    $type,
                    $code,
                    $address ?: null,
                    $email ?: null,
                    $phone ?: null,
                    $id
                ];
            }

            $stmt = $db->prepare($sql);
            $stmt->execute($params);

            // Perbarui identitas institusi pada session
            $_SESSION['admin']['institution_name'] = $name;
            $_SESSION['admin']['institution_type'] = $type;

            if ($newPhotoPath !== null) {
                $_SESSION['admin']['profile_photo'] = $newPhotoPath;

                // Hapus foto lama setelah foto baru berhasil disimpan
                if (!empty($current['profile_photo'])) {
                    $oldRelative = ltrim(
                        (string) $current['profile_photo'],
                        '/\\'
                    );

                    if (strpos($oldRelative, 'uploads/institutions/') === 0) {
                        $oldAbsolute = dirname(__DIR__) .
                            '/public/' . $oldRelative;

                        if (is_file($oldAbsolute)) {
                            @unlink($oldAbsolute);
                        }
                    }
                }
            } else {
                $_SESSION['admin']['profile_photo'] =
                    $current['profile_photo'] ?? '';
            }

            $this->flash(
                'success',
                'Profil institusi berhasil diperbarui.'
            );

            $this->redirect('institution/edit');

        } catch (PDOException $e) {
            if ($absoluteNewPhoto && is_file($absoluteNewPhoto)) {
                @unlink($absoluteNewPhoto);
            }

            error_log($e->getMessage());

            $this->flash(
                'error',
                'Gagal menyimpan perubahan ke database.'
            );

            $this->redirect('institution/edit');

        } catch (Throwable $e) {
            if ($absoluteNewPhoto && is_file($absoluteNewPhoto)) {
                @unlink($absoluteNewPhoto);
            }

            error_log($e->getMessage());

            $this->flash('error', $e->getMessage());

            $this->redirect('institution/edit');
        }
    }
}
