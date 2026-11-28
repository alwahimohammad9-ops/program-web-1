
<?php

require_once __DIR__ . '/../core/controller.php';

class FinanceController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // ======================================
    // KEAMANAN
    // ======================================

    private function institutionId()
    {
        return (int)($_SESSION['admin']['institution_id'] ?? 0);
    }

    private function guard()
    {
        if (empty($_SESSION['admin'])) {
            $this->redirect('login');
        }

        if ($this->institutionId() <= 0) {
            http_response_code(403);
            exit('Institusi tidak valid.');
        }

        if (empty($_SESSION['csrf_finance'])) {
            $_SESSION['csrf_finance'] = bin2hex(random_bytes(32));
        }
    }

    private function verifyPost()
    {
        $this->guard();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method tidak diizinkan.');
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_finance'], $token)
        ) {
            $this->finish('error', 'Sesi formulir tidak valid.');
        }
    }

    private function finish($type, $message)
    {
        $this->flash($type, $message);
        $this->redirect('finance');
    }

    private function validDate($date)
    {
        $parsed = DateTime::createFromFormat('!Y-m-d', (string)$date);

        return $parsed && $parsed->format('Y-m-d') === $date;
    }

    private function validStudent($id)
    {
        $stmt = $this->db->prepare("
            SELECT id FROM students
            WHERE id = ? AND institution_id = ?
        ");

        $stmt->execute([$id, $this->institutionId()]);

        return (bool)$stmt->fetchColumn();
    }

    private function validFeeType($id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM fee_types
            WHERE id = ?
              AND institution_id = ?
              AND is_active = 1
        ");

        $stmt->execute([$id, $this->institutionId()]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function invoicePaid($invoiceId, $excludePaymentId = 0)
    {
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(amount), 0)
            FROM student_payments
            WHERE invoice_id = ?
              AND institution_id = ?
              AND id != ?
        ");

        $stmt->execute([
            $invoiceId,
            $this->institutionId(),
            $excludePaymentId
        ]);

        return (float)$stmt->fetchColumn();
    }

    private function refreshInvoiceStatus($invoiceId)
    {
        $stmt = $this->db->prepare("
            SELECT total_amount, status
            FROM student_invoices
            WHERE id = ? AND institution_id = ?
        ");

        $stmt->execute([$invoiceId, $this->institutionId()]);

        $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$invoice || $invoice['status'] === 'DIBATALKAN') {
            return;
        }

        $paid = $this->invoicePaid($invoiceId);
        $total = (float)$invoice['total_amount'];

        if ($paid >= $total) {
            $status = 'LUNAS';
        } elseif ($paid > 0) {
            $status = 'CICILAN';
        } else {
            $status = 'BELUM LUNAS';
        }

        $stmt = $this->db->prepare("
            UPDATE student_invoices
            SET status = ?
            WHERE id = ? AND institution_id = ?
        ");

        $stmt->execute([
            $status,
            $invoiceId,
            $this->institutionId()
        ]);
    }

    // ======================================
    // DASHBOARD KEUANGAN
    // ======================================

    public function index()
    {
        $this->guard();

        $institutionId = $this->institutionId();

        $stmt = $this->db->prepare("
            SELECT
                COALESCE(SUM(
                    CASE WHEN transaction_type = 'PEMASUKAN'
                    THEN amount ELSE 0 END
                ), 0) AS income,

                COALESCE(SUM(
                    CASE WHEN transaction_type = 'PENGELUARAN'
                    THEN amount ELSE 0 END
                ), 0) AS expense

            FROM finance_transactions
            WHERE institution_id = ?
        ");

        $stmt->execute([$institutionId]);
        $summary = $stmt->fetch(PDO::FETCH_ASSOC);

        $summary['balance'] =
            (float)$summary['income'] -
            (float)$summary['expense'];

        // TRANSAKSI

        $stmt = $this->db->prepare("
            SELECT *
            FROM finance_transactions
            WHERE institution_id = ?
            ORDER BY transaction_date DESC, id DESC
            LIMIT 100
        ");

        $stmt->execute([$institutionId]);
        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // JENIS BIAYA

        $stmt = $this->db->prepare("
            SELECT *
            FROM fee_types
            WHERE institution_id = ?
            ORDER BY id DESC
        ");

        $stmt->execute([$institutionId]);
        $feeTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // SISWA

        $stmt = $this->db->prepare("
            SELECT id, nim, name, student_type
            FROM students
            WHERE institution_id = ?
            ORDER BY name ASC
        ");

        $stmt->execute([$institutionId]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // TAGIHAN: mendukung penerima manual dan data siswa lama

        $stmt = $this->db->prepare("
            SELECT
                i.*,
                COALESCE(NULLIF(i.recipient_name, ''), s.name, '-') AS student_name,
                COALESCE(NULLIF(i.recipient_number, ''), s.nim, '-') AS nim,
                f.fee_name,
                COALESCE((
                    SELECT SUM(p.amount)
                    FROM student_payments p
                    WHERE p.invoice_id = i.id
                      AND p.institution_id = i.institution_id
                ), 0) AS paid_amount
            FROM student_invoices i
            LEFT JOIN students s
                ON s.id = i.student_id
                AND s.institution_id = i.institution_id
            INNER JOIN fee_types f
                ON f.id = i.fee_type_id
                AND f.institution_id = i.institution_id
            WHERE i.institution_id = ?
            ORDER BY i.id DESC
            LIMIT 100
        ");

        $stmt->execute([$institutionId]);
        $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // RIWAYAT PEMBAYARAN: nama diambil dari tagihan agar selalu konsisten

        $stmt = $this->db->prepare("
            SELECT
                p.*,
                COALESCE(NULLIF(i.recipient_name, ''), s.name, '-') AS student_name,
                COALESCE(NULLIF(i.recipient_number, ''), s.nim, '-') AS nim,
                i.recipient_type,
                i.invoice_number,
                f.fee_name
            FROM student_payments p
            INNER JOIN student_invoices i
                ON i.id = p.invoice_id
                AND i.institution_id = p.institution_id
            LEFT JOIN students s
                ON s.id = COALESCE(i.student_id, p.student_id)
                AND s.institution_id = p.institution_id
            INNER JOIN fee_types f
                ON f.id = i.fee_type_id
                AND f.institution_id = i.institution_id
            WHERE p.institution_id = ?
            ORDER BY p.id DESC
            LIMIT 100
        ");

        $stmt->execute([$institutionId]);
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('finance/index', [
            'summary' => $summary,
            'transactions' => $transactions,
            'feeTypes' => $feeTypes,
            'students' => $students,
            'invoices' => $invoices,
            'payments' => $payments,
            'institution' => $_SESSION['admin']['institution_name']
                ?? 'Institusi Pendidikan',
            'csrfToken' => $_SESSION['csrf_finance']
        ]);
    }

    // ======================================
    // TRANSAKSI - TAMBAH
    // ======================================

    public function storeTransaction()
    {
        $this->verifyPost();

        $type = $_POST['transaction_type'] ?? '';
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $date = $_POST['transaction_date'] ?? '';
        $amount = $_POST['amount'] ?? '';
        $method = trim($_POST['payment_method'] ?? '');

        if (
            !in_array($type, ['PEMASUKAN', 'PENGELUARAN'], true) ||
            $category === '' ||
            !is_numeric($amount) ||
            (float)$amount <= 0 ||
            !$this->validDate($date)
        ) {
            $this->finish('error', 'Data transaksi tidak valid.');
        }

        $stmt = $this->db->prepare("
            INSERT INTO finance_transactions
            (
                institution_id,
                transaction_date,
                transaction_type,
                category,
                description,
                amount,
                payment_method
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $this->institutionId(),
            $date,
            $type,
            $category,
            $description,
            (float)$amount,
            $method ?: null
        ]);

        $this->finish('success', 'Transaksi berhasil ditambahkan.');
    }

    // ======================================
    // TRANSAKSI - EDIT
    // ======================================

    public function updateTransaction()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);
        $type = $_POST['transaction_type'] ?? '';
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $date = $_POST['transaction_date'] ?? '';
        $amount = $_POST['amount'] ?? '';
        $method = trim($_POST['payment_method'] ?? '');

        if (
            $id <= 0 ||
            !in_array($type, ['PEMASUKAN', 'PENGELUARAN'], true) ||
            $category === '' ||
            !is_numeric($amount) ||
            (float)$amount <= 0 ||
            !$this->validDate($date)
        ) {
            $this->finish('error', 'Data transaksi tidak valid.');
        }

        $stmt = $this->db->prepare("
            SELECT id FROM student_payments
            WHERE finance_transaction_id = ?
              AND institution_id = ?
        ");

        $stmt->execute([$id, $this->institutionId()]);

        if ($stmt->fetchColumn()) {
            $this->finish(
                'error',
                'Transaksi pembayaran siswa harus diedit melalui menu pembayaran.'
            );
        }

        $stmt = $this->db->prepare("
            UPDATE finance_transactions
            SET
                transaction_type = ?,
                transaction_date = ?,
                category = ?,
                description = ?,
                amount = ?,
                payment_method = ?
            WHERE id = ? AND institution_id = ?
        ");

        $stmt->execute([
            $type,
            $date,
            $category,
            $description,
            (float)$amount,
            $method ?: null,
            $id,
            $this->institutionId()
        ]);

        $this->finish('success', 'Transaksi berhasil diperbarui.');
    }

    // ======================================
    // TRANSAKSI - HAPUS
    // ======================================

    public function deleteTransaction()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);

        $stmt = $this->db->prepare("
            SELECT id FROM student_payments
            WHERE finance_transaction_id = ?
              AND institution_id = ?
        ");

        $stmt->execute([$id, $this->institutionId()]);

        if ($stmt->fetchColumn()) {
            $this->finish(
                'error',
                'Transaksi pembayaran siswa tidak boleh dihapus dari menu ini.'
            );
        }

        $stmt = $this->db->prepare("
            DELETE FROM finance_transactions
            WHERE id = ? AND institution_id = ?
        ");

        $stmt->execute([$id, $this->institutionId()]);

        $this->finish('success', 'Transaksi berhasil dihapus.');
    }

    // ======================================
    // JENIS BIAYA - TAMBAH
    // ======================================

    public function storeFeeType()
    {
        $this->verifyPost();

        $name = trim($_POST['fee_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $amount = $_POST['default_amount'] ?? '';
        $period = $_POST['billing_period'] ?? '';

        if (
            $name === '' ||
            !is_numeric($amount) ||
            (float)$amount < 0 ||
            !in_array($period, [
                'BULANAN', 'TAHUNAN', 'SEKALI', 'LAINNYA'
            ], true)
        ) {
            $this->finish('error', 'Data jenis biaya tidak valid.');
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO fee_types
                (
                    institution_id,
                    fee_name,
                    description,
                    default_amount,
                    billing_period
                )
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $this->institutionId(),
                $name,
                $description,
                (float)$amount,
                $period
            ]);

        } catch (PDOException $e) {
            $this->finish('error', 'Nama jenis biaya sudah digunakan atau tidak valid.');
        }

        $this->finish('success', 'Jenis biaya berhasil ditambahkan.');
    }

    // ======================================
    // JENIS BIAYA - EDIT
    // ======================================

    public function updateFeeType()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['fee_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $amount = $_POST['default_amount'] ?? '';
        $period = $_POST['billing_period'] ?? '';

        if (
            $id <= 0 ||
            $name === '' ||
            !is_numeric($amount) ||
            (float)$amount < 0 ||
            !in_array($period, [
                'BULANAN', 'TAHUNAN', 'SEKALI', 'LAINNYA'
            ], true)
        ) {
            $this->finish('error', 'Data jenis biaya tidak valid.');
        }

        try {
            $stmt = $this->db->prepare("
                UPDATE fee_types
                SET
                    fee_name = ?,
                    description = ?,
                    default_amount = ?,
                    billing_period = ?
                WHERE id = ? AND institution_id = ?
            ");

            $stmt->execute([
                $name,
                $description,
                (float)$amount,
                $period,
                $id,
                $this->institutionId()
            ]);

        } catch (PDOException $e) {
            $this->finish('error', 'Nama biaya sudah digunakan.');
        }

        $this->finish('success', 'Jenis biaya berhasil diperbarui.');
    }

    // ======================================
    // JENIS BIAYA - HAPUS
    // ======================================

    public function deleteFeeType()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);

        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM student_invoices
            WHERE fee_type_id = ?
              AND institution_id = ?
        ");

        $stmt->execute([$id, $this->institutionId()]);

        $used = (int)$stmt->fetchColumn() > 0;

        if ($used) {
            // Jenis biaya yang sudah dipakai tidak dihapus
            // agar histori tagihan tetap aman.

            $stmt = $this->db->prepare("
                UPDATE fee_types
                SET is_active = 0
                WHERE id = ? AND institution_id = ?
            ");

            $stmt->execute([$id, $this->institutionId()]);

            $this->finish(
                'success',
                'Jenis biaya dinonaktifkan karena sudah digunakan pada tagihan.'
            );
        }

        $stmt = $this->db->prepare("
            DELETE FROM fee_types
            WHERE id = ? AND institution_id = ?
        ");

        $stmt->execute([$id, $this->institutionId()]);

        $this->finish('success', 'Jenis biaya berhasil dihapus.');
    }

    // ======================================
    // TAGIHAN - TAMBAH
    // ======================================

    public function storeInvoice()
    {
        $this->verifyPost();

        // Tagihan menggunakan penerima manual, tidak wajib terdaftar di tabel students.
        $recipientType = strtoupper(trim($_POST['recipient_type'] ?? 'SISWA'));
        $recipientName = trim($_POST['recipient_name'] ?? '');
        $recipientNumber = trim($_POST['recipient_number'] ?? '');
        $feeTypeId = (int)($_POST['fee_type_id'] ?? 0);
        $period = trim($_POST['period_label'] ?? '');
        $amount = $_POST['total_amount'] ?? '';
        $issueDate = $_POST['issue_date'] ?? '';
        $dueDate = $_POST['due_date'] ?? '';

        if (!in_array($recipientType, ['SISWA', 'MAHASISWA'], true) || $recipientName === '') {
            $this->finish('error', 'Jenis dan nama penerima wajib diisi.');
        }

        if (mb_strlen($recipientName) > 150 || mb_strlen($recipientNumber) > 30) {
            $this->finish('error', 'Nama atau nomor identitas penerima terlalu panjang.');
        }

        $fee = $this->validFeeType($feeTypeId);
        if (!$fee) {
            $this->finish('error', 'Jenis biaya tidak ditemukan atau tidak aktif.');
        }

        if (!$this->validDate($issueDate)) {
            $this->finish('error', 'Tanggal tagihan tidak valid.');
        }

        if ($dueDate !== '' && (!$this->validDate($dueDate) || $dueDate < $issueDate)) {
            $this->finish('error', 'Tanggal jatuh tempo tidak valid.');
        }

        $amount = $amount === ''
            ? (float)$fee['default_amount']
            : (is_numeric($amount) ? (float)$amount : -1);

        if ($amount <= 0) {
            $this->finish('error', 'Nominal tagihan harus lebih dari nol.');
        }

        $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));

        $stmt = $this->db->prepare("
            INSERT INTO student_invoices
            (institution_id, student_id, recipient_type, recipient_name, recipient_number,
             fee_type_id, invoice_number, period_label, issue_date, due_date, total_amount, status)
            VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'BELUM LUNAS')
        ");

        $stmt->execute([
            $this->institutionId(),
            $recipientType,
            $recipientName,
            $recipientNumber !== '' ? $recipientNumber : null,
            $feeTypeId,
            $invoiceNumber,
            $period ?: null,
            $issueDate,
            $dueDate ?: null,
            $amount
        ]);

        $this->finish('success', 'Tagihan berhasil dibuat: ' . $invoiceNumber);
    }

    // ======================================
    // TAGIHAN - EDIT
    // ======================================

    public function updateInvoice()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);
        $recipientType = strtoupper(trim($_POST['recipient_type'] ?? 'SISWA'));
        $recipientName = trim($_POST['recipient_name'] ?? '');
        $recipientNumber = trim($_POST['recipient_number'] ?? '');
        $feeTypeId = (int)($_POST['fee_type_id'] ?? 0);
        $period = trim($_POST['period_label'] ?? '');
        $amount = $_POST['total_amount'] ?? '';
        $issueDate = $_POST['issue_date'] ?? '';
        $dueDate = $_POST['due_date'] ?? '';

        if ($id <= 0 || !in_array($recipientType, ['SISWA', 'MAHASISWA'], true) ||
            $recipientName === '' || mb_strlen($recipientName) > 150 ||
            mb_strlen($recipientNumber) > 30 || !$this->validDate($issueDate)) {
            $this->finish('error', 'Data penerima atau tagihan tidak valid.');
        }

        if ($dueDate !== '' && (!$this->validDate($dueDate) || $dueDate < $issueDate)) {
            $this->finish('error', 'Tanggal jatuh tempo tidak valid.');
        }

        if (!is_numeric($amount) || (float)$amount <= 0) {
            $this->finish('error', 'Nominal tagihan tidak valid.');
        }

        $fee = $this->validFeeType($feeTypeId);
        if (!$fee) {
            $this->finish('error', 'Jenis biaya tidak ditemukan atau tidak aktif.');
        }

        $stmt = $this->db->prepare("
            SELECT id, status FROM student_invoices
            WHERE id = ? AND institution_id = ?
        ");
        $stmt->execute([$id, $this->institutionId()]);
        $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$invoice || $invoice['status'] === 'DIBATALKAN') {
            $this->finish('error', 'Tagihan tidak ditemukan atau dibatalkan.');
        }

        $paid = $this->invoicePaid($id);
        if ((float)$amount < $paid) {
            $this->finish('error', 'Nominal tagihan tidak boleh lebih kecil dari total pembayaran.');
        }

        $stmt = $this->db->prepare("
            UPDATE student_invoices
            SET student_id = NULL, recipient_type = ?, recipient_name = ?, recipient_number = ?,
                fee_type_id = ?, period_label = ?, issue_date = ?, due_date = ?, total_amount = ?
            WHERE id = ? AND institution_id = ?
        ");

        $stmt->execute([
            $recipientType,
            $recipientName,
            $recipientNumber !== '' ? $recipientNumber : null,
            $feeTypeId,
            $period ?: null,
            $issueDate,
            $dueDate ?: null,
            (float)$amount,
            $id,
            $this->institutionId()
        ]);

        $this->refreshInvoiceStatus($id);
        $this->finish('success', 'Tagihan berhasil diperbarui.');
    }

    // ======================================
    // TAGIHAN - HAPUS
    // ======================================

    public function deleteInvoice()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);

        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM student_payments
            WHERE invoice_id = ?
              AND institution_id = ?
        ");

        $stmt->execute([$id, $this->institutionId()]);

        if ((int)$stmt->fetchColumn() > 0) {
            $this->finish(
                'error',
                'Tagihan sudah memiliki pembayaran. Hapus atau koreksi pembayaran terlebih dahulu.'
            );
        }

        $stmt = $this->db->prepare("
            DELETE FROM student_invoices
            WHERE id = ? AND institution_id = ?
        ");

        $stmt->execute([$id, $this->institutionId()]);

        $this->finish('success', 'Tagihan berhasil dihapus.');
    }

    // ======================================
    // PEMBAYARAN - TAMBAH
    // ======================================

    public function storePayment()
    {
        $this->verifyPost();

        $invoiceId = (int)($_POST['invoice_id'] ?? 0);
        $amount = $_POST['amount'] ?? '';
        $date = $_POST['payment_date'] ?? '';
        $method = trim($_POST['payment_method'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if (
            $invoiceId <= 0 ||
            !is_numeric($amount) ||
            (float)$amount <= 0 ||
            !$this->validDate($date)
        ) {
            $this->finish('error', 'Data pembayaran tidak valid.');
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                SELECT *
                FROM student_invoices
                WHERE id = ? AND institution_id = ?
                FOR UPDATE
            ");

            $stmt->execute([$invoiceId, $this->institutionId()]);
            $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$invoice || $invoice['status'] === 'DIBATALKAN') {
                throw new RuntimeException('Tagihan tidak valid.');
            }

            $paid = $this->invoicePaid($invoiceId);
            $paymentAmount = (float)$amount;
            $remaining = (float)$invoice['total_amount'] - $paid;

            if ($paymentAmount > $remaining || $remaining <= 0) {
                throw new RuntimeException('Nominal melebihi sisa tagihan.');
            }

            $receipt = 'KWT-' . date('Ymd') . '-' .
                strtoupper(bin2hex(random_bytes(4)));

            $stmt = $this->db->prepare("
                INSERT INTO finance_transactions
                (
                    institution_id,
                    transaction_date,
                    transaction_type,
                    category,
                    description,
                    amount,
                    payment_method
                )
                VALUES (?, ?, 'PEMASUKAN', ?, ?, ?, ?)
            ");

            $stmt->execute([
                $this->institutionId(),
                $date,
                'Pembayaran ' . $invoice['invoice_number'],
                'Pembayaran tagihan siswa',
                $paymentAmount,
                $method ?: null
            ]);

            $transactionId = (int)$this->db->lastInsertId();

            $stmt = $this->db->prepare("
                INSERT INTO student_payments
                (
                    institution_id,
                    invoice_id,
                    student_id,
                    payment_date,
                    amount,
                    payment_method,
                    receipt_number,
                    finance_transaction_id,
                    notes
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $this->institutionId(),
                $invoiceId,
                $invoice['student_id'],
                $date,
                $paymentAmount,
                $method ?: null,
                $receipt,
                $transactionId,
                $notes ?: null
            ]);

            $this->refreshInvoiceStatus($invoiceId);

            $this->db->commit();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            $message = $e instanceof RuntimeException
                ? $e->getMessage()
                : 'Pembayaran gagal disimpan.';

            $this->finish('error', $message);
        }

        $this->finish('success', 'Pembayaran berhasil. Kuitansi: ' . $receipt);
    }

    // ======================================
    // PEMBAYARAN - EDIT
    // ======================================

    public function updatePayment()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);
        $date = $_POST['payment_date'] ?? '';
        $amount = $_POST['amount'] ?? '';
        $method = trim($_POST['payment_method'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if (
            $id <= 0 ||
            !is_numeric($amount) ||
            (float)$amount <= 0 ||
            !$this->validDate($date)
        ) {
            $this->finish('error', 'Data pembayaran tidak valid.');
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                SELECT *
                FROM student_payments
                WHERE id = ? AND institution_id = ?
                FOR UPDATE
            ");

            $stmt->execute([$id, $this->institutionId()]);
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$payment) {
                throw new RuntimeException('Pembayaran tidak ditemukan.');
            }

            $stmt = $this->db->prepare("
                SELECT *
                FROM student_invoices
                WHERE id = ? AND institution_id = ?
                FOR UPDATE
            ");

            $stmt->execute([
                $payment['invoice_id'],
                $this->institutionId()
            ]);

            $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$invoice || $invoice['status'] === 'DIBATALKAN') {
                throw new RuntimeException('Tagihan tidak valid.');
            }

            $otherPaid = $this->invoicePaid(
                $payment['invoice_id'],
                $id
            );

            if (
                $otherPaid + (float)$amount >
                (float)$invoice['total_amount']
            ) {
                throw new RuntimeException(
                    'Pembayaran melebihi total tagihan.'
                );
            }

            $stmt = $this->db->prepare("
                UPDATE student_payments
                SET
                    payment_date = ?,
                    amount = ?,
                    payment_method = ?,
                    notes = ?
                WHERE id = ? AND institution_id = ?
            ");

            $stmt->execute([
                $date,
                (float)$amount,
                $method ?: null,
                $notes ?: null,
                $id,
                $this->institutionId()
            ]);

            if (!empty($payment['finance_transaction_id'])) {
                $stmt = $this->db->prepare("
                    UPDATE finance_transactions
                    SET
                        transaction_date = ?,
                        amount = ?,
                        payment_method = ?
                    WHERE id = ?
                      AND institution_id = ?
                ");

                $stmt->execute([
                    $date,
                    (float)$amount,
                    $method ?: null,
                    $payment['finance_transaction_id'],
                    $this->institutionId()
                ]);
            }

            $this->refreshInvoiceStatus($payment['invoice_id']);

            $this->db->commit();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            $message = $e instanceof RuntimeException
                ? $e->getMessage()
                : 'Gagal memperbarui pembayaran.';

            $this->finish('error', $message);
        }

        $this->finish('success', 'Pembayaran berhasil diperbarui.');
    }

    // ======================================
    // PEMBAYARAN - HAPUS
    // ======================================

    public function deletePayment()
    {
        $this->verifyPost();

        $id = (int)($_POST['id'] ?? 0);

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                SELECT *
                FROM student_payments
                WHERE id = ? AND institution_id = ?
                FOR UPDATE
            ");

            $stmt->execute([$id, $this->institutionId()]);
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$payment) {
                throw new RuntimeException('Pembayaran tidak ditemukan.');
            }

            $stmt = $this->db->prepare("
                DELETE FROM student_payments
                WHERE id = ? AND institution_id = ?
            ");

            $stmt->execute([$id, $this->institutionId()]);

            if (!empty($payment['finance_transaction_id'])) {
                $stmt = $this->db->prepare("
                    DELETE FROM finance_transactions
                    WHERE id = ? AND institution_id = ?
                ");

                $stmt->execute([
                    $payment['finance_transaction_id'],
                    $this->institutionId()
                ]);
            }

            $this->refreshInvoiceStatus($payment['invoice_id']);

            $this->db->commit();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            $message = $e instanceof RuntimeException
                ? $e->getMessage()
                : 'Gagal menghapus pembayaran.';

            $this->finish('error', $message);
        }

        $this->finish('success', 'Pembayaran berhasil dihapus.');
    }
}
