<?php

require_once './classes/StudentManager.php';
require_once './classes/Student.php';

// code to execute the main function (entry point)

$student_manager = new StudentManager();

$student_manager->add_student("Ali",65);
$student_manager->add_student("Ahmed",73);
$student_manager->add_student("Laila",81);
$student_manager->add_student("Noha",69);


$student_manager->display_students();
