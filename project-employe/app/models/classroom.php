
<?php

require_once __DIR__ . '/../core/model.php';

class Classroom extends Model
{
    // Menampilkan kelas berdasarkan institusi
    public function all($institutionId)
    {
        $sql = "SELECT c.*, t.name AS homeroom_teacher
                FROM classes c
                LEFT JOIN teachers t
                    ON c.homeroom_teacher_id = t.id
                    AND t.institution_id = c.institution_id
                WHERE c.institution_id = :institution_id
                ORDER BY c.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'institution_id' => $institutionId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mencari kelas
    public function find($id, $institutionId)
    {
        $sql = "SELECT * FROM classes
                WHERE id = :id
                AND institution_id = :institution_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'institution_id' => $institutionId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menambah kelas
    public function create($data)
    {
        $sql = "INSERT INTO classes
                (institution_id, class_name, level,
                 academic_year, homeroom_teacher_id, capacity)
                VALUES
                (:institution_id, :class_name, :level,
                 :academic_year, :homeroom_teacher_id, :capacity)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    // Mengubah kelas
    public function update($id, $institutionId, $data)
    {
        $sql = "UPDATE classes SET
                class_name = :class_name,
                level = :level,
                academic_year = :academic_year,
                homeroom_teacher_id = :homeroom_teacher_id,
                capacity = :capacity
                WHERE id = :id
                AND institution_id = :institution_id";

        $data['id'] = $id;
        $data['institution_id'] = $institutionId;

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    // Menghapus kelas
    public function delete($id, $institutionId)
    {
        $sql = "DELETE FROM classes
                WHERE id = :id
                AND institution_id = :institution_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'institution_id' => $institutionId
        ]);
    }

    // Menghitung jumlah kelas
    public function count($institutionId)
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM classes
             WHERE institution_id = :institution_id"
        );

        $stmt->execute([
            'institution_id' => $institutionId
        ]);

        return (int)$stmt->fetchColumn();
    }
}
