<?php

require_once __DIR__ . "/../wrapper/db.php";

class StudentRepository
{
    private $database;

    public function __construct()
    {
        $this->database = new Database();
        $this->database->ensure_connection();

    }

    public function get_last_insert_id()
    {
        return $this->database->connection->insert_id;
    }

    public function list_students()
    {
        $query = "SELECT * FROM student";
        $response = $this->database->executeQuery($query);
        return $response;
    }

    public function add_student($first_name, $middle_name, $last_name, $birthdate, $email, $address, $college, $program)
    {
        $query = "INSERT INTO student (first_name, middle_name, last_name, birthdate, email, address, college, program) VALUES ('$first_name', '$middle_name', '$last_name', '$birthdate', '$email', '$address', '$college', '$program')";

        if ($this->database->executeQuery($query)) {
            return $this->database->get_last_insert_id();
        }

        return false;
    }

    public function delete_student($id)
    {
        $query = "DELETE FROM student WHERE student.id = $id";

        return $this->database->executeQuery($query);
    }

    public function get_student($id) {
        $query = "SELECT * FROM student WHERE id = $id";
        $response = $this->database->executeQuery($query);
        return $response;
    }

    public function edit_student($id, $first_name, $middle_name, $last_name, $birthdate, $email, $address, $college, $program)
    {
        $query = "UPDATE student SET first_name = '$first_name', middle_name = '$middle_name', last_name = '$last_name', birthdate = '$birthdate', email = '$email', address = '$address', college = '$college', program = '$program' WHERE id = $id";

        return $this->database->executeQuery($query);
    }
}

?>