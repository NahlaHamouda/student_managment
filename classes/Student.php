<?php

//class student

class Student {

private string $name;
private int $grade;


//  Gitter
public function __construct(string $name, int $grade) {
   $this->name = $name;
   $this->grade = $grade;
}
//  Gitter
public function getName() : string {
    return $this->name;
}
public function getGrade() : int {
    return $this->grade;
}

public function setGrade($grade) {
    $this->grade = $grade;
}
}

    