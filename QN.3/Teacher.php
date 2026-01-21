<?php
require_once __DIR__ . "/Person.php";

class Teacher extends Person {
    private $teacherId;
    private $department;
    private $subjects = [];

    public function __construct($teacherId, $name, $email, $phone, $department) {
        parent::__construct($name, $email, $phone);
        $this->teacherId = $teacherId;
        $this->department = $department;
    }

    public function addSubject($subject) {
        $this->subjects[] = $subject;
    }

    public function getRole() {
        return "Teacher";
    }

    public function getTeacherData() {
        return [
            "id" => $this->teacherId,
            "name" => $this->name,
            "email" => $this->email,
            "department" => $this->department,
            "subjects" => implode(", ", $this->subjects)
        ];
    }
}
