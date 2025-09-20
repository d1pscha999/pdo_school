<?php
require_once __DIR__ . '/Database.php';

class Attendance extends Database {
    public function create($student_id, $attend_date, $status) {
        $sql = "INSERT INTO attendance (student_id, attend_date, status) 
                VALUES (:student_id, :attend_date, :status)";
        return $this->execute($sql, [
            'student_id' => $student_id,
            'attend_date' => $attend_date,
            'status' => $status
        ]);
    }

    public function getAll() {
        $sql = "SELECT a.id, s.name as student_name, a.attend_date, a.status 
                FROM attendance a
                JOIN students s ON a.student_id = s.id";
        return $this->fetchAll($sql);
    }

    public function getById($id) {
        $sql = "SELECT * FROM attendance WHERE id = :id";
        return $this->fetch($sql, ['id' => $id]);
    }

    public function update($id, $student_id, $attend_date, $status) {
        $sql = "UPDATE attendance SET student_id=:student_id, attend_date=:attend_date, status=:status WHERE id = :id";
        return $this->execute($sql, [
            'id' => $id,
            'student_id' => $student_id,
            'attend_date' => $attend_date,
            'status' => $status
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM attendance WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
