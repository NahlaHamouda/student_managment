<?php

require_once './classes/StudentManager.php';
require_once './classes/Student.php';

// code to execute the main function (entry point)

// $student_manager = new StudentManager();
// $student_manager->add_student("Ali",65);
// $student_manager->add_student("Ahmed",73);
// $student_manager->add_student("Laila",81);
// $student_manager->add_student("khaled",120);
// $student_manager->add_student("Noha",69);
// $student_manager->display_students();
// $student_manager->remove_student("Mohamed");
// $student_manager->update_grade("khaled",80);
// $student_manager->display_students();


// code to execute the main function (entry point)

$student_manager = new StudentManager();

echo "Welcome to Student Manager >>> \n";
  while(true)
   {
      echo "1.  Add Student  \n";
      echo "2.  Remove Student \n";
      echo "3.  Update Student Grade \n";
      echo "4.  Display Students \n";
      echo "5.  Exit \n";
      echo "choose an option : \n";

      $choice = fgets(STDIN);
      if ($choice <= 5 && $choice > 0)
        {
           switch($choice)
             {
                 case 1:
                        echo "Enter student name : ";
                        $name=fgets(STDIN);
                        echo "Enter student grade : ";
                        $grade=fgets(STDIN);
 
                        $student_manager->add_student($name,$grade);
                        break;

                 case 2:
                        echo "Enter student name to delete : ";
                        $del_student = fgets(STDIN);
                        $student_manager->remove_student($del_student);
                        break;

                 case 3:
                        echo "Enter student name to update grade :";
                        $name_up_grade = fgets(STDIN);
                        echo "Enter new grade :";
                        $updated_grade = fgets(STDIN);

                        $student_manager->update_grade( $name_up_grade,$updated_grade);
                        break;

                 case 4:
                         echo "--- Students List : \n";
                         $student_manager->display_students();
                         break;  

                 case 5:
                         echo "Exited successfully ...\n";
                         exit;     
              }
        }
        else
            {
                echo "invalid choice! Please enter a valid number --  \n ";
             }

   }











