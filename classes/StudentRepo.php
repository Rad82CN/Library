<?php

require_once __DIR__ . '/../dbConfig.php';
require_once "Student.php";

class StudentRepo
{
    private $conn;
    
    public function __construct()
    {
        $this->conn = getDbConnection();
    }

    // public function test()
    // {
    //     if($this->conn)
    //     {
    //         echo "connected";
    //     } else {
    //         echo "failed";
    //     }
    // }

    public function create(string $name): Student
    {
        $query = "INSERT INTO students (name) VALUES (:name)";
        $statement = $this->conn->prepare($query);
        $statement->execute([
            ':name' => $name
        ]);

        $id = $this->conn->lastInsertId();
        return new Student($id, $name);
    }

    public function readOne(int $id): string
    {
        $query = "SELECT * FROM students WHERE id = :id";
        $statement = $this->conn->prepare($query);
        $statement->execute([
            ':id' => $id
        ]);

        $student = $statement->fetch(PDO::FETCH_ASSOC);

        if($student)
        {
            return "Student name: " . $student['name'] . PHP_EOL . 
            "Student id: " . $student['id'] . PHP_EOL .
            "Student registered at: " . $student['created_at'];
        } 
        else
        {
            return "student not found!";
        }
    }

    public function readAll(): array
    {
        $query = "SELECT * FROM students";
        $statement = $this->conn->prepare($query);
        $statement->execute();

        $students = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $students;
    }

    public function update(string $newName, int $id)
    {
        $query = "UPDATE students SET name = :name WHERE id = :id";
        $statement = $this->conn->prepare($query);
        $statement->execute([
            ':name' => $newName,
            ':id' => $id,
        ]);

        echo "Students new name: {$newName}";
    }

    public function delete(int $id)
    {
        $query = "DELETE FROM students WHERE id = :id";
        $statement = $this->conn->prepare($query);
        $statement->execute([
            ':id' => $id
        ]);

        echo "Student id {$id} has been deleted!";
    }
}

?>