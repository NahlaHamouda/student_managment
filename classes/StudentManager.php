<?php

require_once 'Student.php';
// class manage students

class StudentManager {

private $students = [];

public function add_student (string $name , int $grade) {
   // array_push($this->students, new Student($name, $grade));

     $this->$students[$name]= new Student($name, $grade) ;
}

public function display_students() {
    if(empty($this->students))
        {
            echo "No students found!";
        }
    else{
     foreach ($this->$students as $student) {
        echo "Student : ".$student.getName() ."\n";
        # code...
     }
    }
}
}


