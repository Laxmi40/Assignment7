<?php
require_once __DIR__ . "/Person.php";

class Student extends Person {
    private $studentId;
    private $course;
    private $semester;
    private $marks = [];

    public function __construct($studentId, $name, $email, $phone, $course, $semester) {
        parent::__construct($name, $email, $phone);
        $this->studentId = $studentId;
        $this->course = $course;
        $this->semester = $semester;
    }

    public function addMarks($mark) {
        $this->marks[] = $mark;
    }

    public function calculateGPA() {
        if (count($this->marks) == 0) return 0;
        return round((array_sum($this->marks) / count($this->marks)) / 100 * 4, 2);
    }

    public function getRole() {
        return "Student";
    }

    public function getStudentData() {
        return [
            "id" => $this->studentId,
            "name" => $this->name,
            "email" => $this->email,
            "course" => $this->course,
            "semester" => $this->semester,
            "gpa" => $this->calculateGPA()
        ];
    }
}
