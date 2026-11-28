
<?php

require_once __DIR__ . '/../core/model.php';

class Student extends Model
{
    public function getStudentType($institutionId)
    {
        $sql = "SELECT institution_type
                FROM institutions
                WHERE id = :id
                AND status = 'active'
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $institutionId]);

        $institution = $stmt->fetch();

        if (!$institution) {
            throw new RuntimeException('Institusi tidak ditemukan atau tidak aktif.');
        }

        return strtoupper($institution['institution_type']) === 'UNIVERSITAS'
            ? 'MAHASISWA'
            : 'SISWA';
    }
    public function all($institutionId)
    {
        $sql = "SELECT *
                FROM students
                WHERE institution_id = :institution_id
                ORDER BY id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'institution_id' => $institutionId
        ]);

        return $stmt->fetchAll();
    }
    public function find($id, $institutionId)
    {
        $sql = "SELECT *
                FROM students
                WHERE id = :id
                AND institution_id = :institution_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'institution_id' => $institutionId
        ]);

        return $stmt->fetch();
    }
    public function create($data, $institutionId, $studentType)
    {
        $sql = "INSERT INTO students
                (institution_id, student_type, nim, name, major, semester, gpa)
                VALUES
                (:institution_id, :student_type, :nim, :name, :major, :semester, :gpa)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'institution_id' => $institutionId,
            'student_type' => $studentType,
            'nim' => $data['nim'],
            'name' => $data['name'],
            'major' => $data['major'],
            'semester' => $data['semester'],
            'gpa' => $data['gpa']
        ]);
    }
    public function update($id, $data, $institutionId)
    {
        $sql = "UPDATE students SET
                nim = :nim,
                name = :name,
                major = :major,
                semester = :semester,
                gpa = :gpa
                WHERE id = :id
                AND institution_id = :institution_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nim' => $data['nim'],
            'name' => $data['name'],
            'major' => $data['major'],
            'semester' => $data['semester'],
            'gpa' => $data['gpa'],
            'id' => $id,
            'institution_id' => $institutionId
        ]);
    }
    public function delete($id, $institutionId)
    {
        $sql = "DELETE FROM students
                WHERE id = :id
                AND institution_id = :institution_id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'institution_id' => $institutionId
        ]);

        return $stmt->rowCount() > 0;
    }
}
