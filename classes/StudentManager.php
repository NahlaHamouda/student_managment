<?php

require_once 'Student.php';
// class manage students

class StudentManager {

private $students = [];

public function add_student (string $name , int $grade) {
   // array_push($this->students, new Student($name, $grade));
      if($grade> 100 || $grade< 0) 
         $grade = -1;
     $this->students[$name]= new Student($name, $grade) ;
}

public function update_grade (string $name , int $grade) {
    if(isset($this->students[$name]))
        {
          $this->students[$name]->setGrade($grade);
        }
        else
            {
              echo "   * Student '".$name."' is not found! ... \n";
            }

}

public function remove_student (string $name) {
    if(isset($this->students[$name]))
          { unset($this->students[$name]);}
        else
            { 
                echo "   * Student '".$name."' is not found! ... \n";
            }
   
}

public function display_students() {
    if(empty($this->students))
        {
            echo "No students found!";
        }
    else{
        echo "{-1} unvalid grade... \n";
        echo "===================================== \n";
    foreach ($this->students as $student)
     
        { echo " Student : ".$student->getName()." / Grade : " . $student->getGrade()."\n";}
         echo "===================================== \n";
         
        }
   }
}


