<?php
require_once __DIR__ . "/Student.php";
require_once __DIR__ . "/Teacher.php";

// Students
$s1 = new Student("S101", "Laxmi Kumari", "laxmi@gmail.com", "9800000000", "BCA", "4th");
$s1->addMarks(80);
$s1->addMarks(75);
$s1->addMarks(90);

$s2 = new Student("S102", "Amit Sharma", "amit@gmail.com", "9811111111", "BSc CSIT", "2nd");
$s2->addMarks(70);
$s2->addMarks(85);
$s2->addMarks(88);

$students = [$s1, $s2];
// Output check
echo "Program runs successfully!";

echo "<h2>Students List</h2>";
echo "<table border='1' cellpadding='8'>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Semester</th>
    <th>GPA</th>
</tr>";

foreach ($students as $student) {
    $data = $student->getStudentData();
    echo "<tr>
        <td>{$data['id']}</td>
        <td>{$data['name']}</td>
        <td>{$data['email']}</td>
        <td>{$data['course']}</td>
        <td>{$data['semester']}</td>
        <td>{$data['gpa']}</td>
    </tr>";
}
echo "</table>";

// Teachers
$t1 = new Teacher("T201", "Ramesh Sir", "ramesh@gmail.com", "9822222222", "Computer Science");
$t1->addSubject("OOP");
$t1->addSubject("DBMS");

$teachers = [$t1];



echo "<h2>Teachers List</h2>";
echo "<table border='1' cellpadding='8'>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Subjects</th>
</tr>";

foreach ($teachers as $teacher) {
    $data = $teacher->getTeacherData();
    echo "<tr>
        <td>{$data['id']}</td>
        <td>{$data['name']}</td>
        <td>{$data['email']}</td>
        <td>{$data['department']}</td>
        <td>{$data['subjects']}</td>
    </tr>";
}
echo "</table>";
