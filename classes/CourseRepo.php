<?php

require_once __DIR__ ."/../dbConfig.php";
require_once "Course.php";

class CourseRepo
{
    private $conn;

    public function __construct()
    {
        $this->conn = getDbConnection();
    }

    public function create(string $title): Course
    {
        $query = "INSERT INTO courses (title) VALUES (:title)";
        $statement = $this->conn->prepare($query);
        $statement->execute([
            ':title' => $title,
        ]);

        $id = $this->conn->lastInsertId();
        return new Course($id, $title);
    }

    public function readOne(int $id)
    {
        $query = "SELECT * FROM courses WHERE id = :id";
        $statement = $this->conn->prepare($query);
        $statement->execute([
            ':id' => $id,
        ]);

        $course = $statement->fetch(PDO::FETCH_ASSOC);

        if($course)
        {
            return "Course name: " . $course['title'] . PHP_EOL . 
            "Course id: " . $course['id'] . PHP_EOL .
            "Course registered at: " . $course['created_at'];
        } else
        {
            return "Course not found!";
        }
    }

    public function readAll(): array
    {
        $query = "SELECT * FROM courses";
        $statement = $this->conn->prepare($query);
        $statement->execute();

        $courses = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $courses;
    }

    public function update(int $id, string $newTitle)
    {
        $query = "UPDATE courses SET title = :title WHERE id = :id";
        $statement = $this->conn->prepare($query);
        $statement->execute([
            ':id' => $id,
            ':title' => $newTitle,
        ]);

        echo "New course title: {$newTitle}";
    }

    public function delete(int $id)
    {
        $query = "DELETE FROM courses WHERE id = :id";
        $statement = $this->conn->prepare($query);
        $statement->execute([
            ':id' => $id,
        ]);

        echo "Course id {$id} has been deleted!";
    }
}

?>