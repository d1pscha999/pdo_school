<?php
require_once __DIR__ . '/Database.php';

class Student extends Database {
    public function create($name, $email) {
        $sql = "INSERT INTO students (name, email) VALUES (:name, :email)";
        return $this->execute($sql, ['name' => $name, 'email' => $email]);
    }

    public function getAll() {
        return $this->fetchAll("SELECT * FROM students");
    }

    public function getById($id) {
        return $this->fetch("SELECT * FROM students WHERE id = :id", ['id' => $id]);
    }

    public function update($id, $name, $email) {
        $sql = "UPDATE students SET name = :name, email = :email WHERE id = :id";
        return $this->execute($sql, ['id' => $id, 'name' => $name, 'email' => $email]);
    }

    public function delete($id) {
        $sql = "DELETE FROM students WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
