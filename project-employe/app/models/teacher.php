
<?php

require_once __DIR__ . '/../core/model.php';

class Teacher extends Model
{
    // Menampilkan guru/dosen berdasarkan institusi
    public function all($institutionId)
    {
        $sql = "SELECT id, institution_id, employee_number, name,
                       gender, phone, email, position, username,
                       account_status, created_at
                FROM teachers
                WHERE institution_id = :institution_id
                ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'institution_id' => $institutionId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mencari berdasarkan ID dan institusi
    public function find($id, $institutionId)
    {
        $sql = "SELECT id, institution_id, employee_number, name,
                       gender, phone, email, position, username,
                       account_status
                FROM teachers
                WHERE id = :id
                AND institution_id = :institution_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'institution_id' => $institutionId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Memeriksa username yang sudah digunakan
    public function usernameExists($username, $excludeId = 0)
    {
        $sql = "SELECT COUNT(*)
                FROM teachers
                WHERE username = :username
                AND id != :exclude_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'username' => $username,
            'exclude_id' => $excludeId
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Menambahkan guru/dosen beserta akun login
    public function create($data)
    {
        $sql = "INSERT INTO teachers
                (
                    institution_id,
                    employee_number,
                    name,
                    gender,
                    phone,
                    email,
                    position,
                    username,
                    password,
                    account_status
                )
                VALUES
                (
                    :institution_id,
                    :employee_number,
                    :name,
                    :gender,
                    :phone,
                    :email,
                    :position,
                    :username,
                    :password,
                    'active'
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'institution_id' => $data['institution_id'],
            'employee_number' => $data['employee_number'],
            'name' => $data['name'],
            'gender' => $data['gender'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'position' => $data['position'],
            'username' => $data['username'],
            'password' => $data['password']
        ]);
    }

    // Memperbarui data guru/dosen
    public function update($id, $institutionId, $data)
    {
        $sql = "UPDATE teachers SET
                    employee_number = :employee_number,
                    name = :name,
                    gender = :gender,
                    phone = :phone,
                    email = :email,
                    position = :position,
                    username = :username
                WHERE id = :id
                AND institution_id = :institution_id";

        $params = [
            'employee_number' => $data['employee_number'],
            'name' => $data['name'],
            'gender' => $data['gender'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'position' => $data['position'],
            'username' => $data['username'],
            'id' => $id,
            'institution_id' => $institutionId
        ];

        // Password hanya diperbarui jika diisi
        if (!empty($data['password'])) {
            $sql = "UPDATE teachers SET
                        employee_number = :employee_number,
                        name = :name,
                        gender = :gender,
                        phone = :phone,
                        email = :email,
                        position = :position,
                        username = :username,
                        password = :password
                    WHERE id = :id
                    AND institution_id = :institution_id";

            $params['password'] = $data['password'];
        }

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    // Menghapus guru/dosen
    public function delete($id, $institutionId)
    {
        $sql = "DELETE FROM teachers
                WHERE id = :id
                AND institution_id = :institution_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'institution_id' => $institutionId
        ]);
    }

    // Menghitung jumlah guru/dosen
    public function count($institutionId)
    {
        $sql = "SELECT COUNT(*)
                FROM teachers
                WHERE institution_id = :institution_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'institution_id' => $institutionId
        ]);

        return (int) $stmt->fetchColumn();
    }
}
