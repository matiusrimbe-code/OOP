<?php

class Student {
    var $firstName;
    var $lastName;
    var $country = 'None';

    function sayHello() {
        return 'Hello World!';
    }

    function fullName() {
        return $this->firstName . ' ' . $this->lastName;
    }
}

$student1 = new Student;
$student2 = new Student;

echo $student1->country . "<br/>";
echo $student2->country . "<br/>";

$student1->firstName = "Matius";
$student1->lastName = "Rimbe";
$student1->country = "Indonesia";

$student2->firstName = "Ririn";
$student2->lastName = "Handayani";
$student2->country = "Indonesia";

echo $student1->fullName() . "<br/>";
echo $student2->fullName() . "<br/>";
echo "{$student1->fullName()} ({$student1->country}) MENIKAH dengan {$student2->fullName()} ($student2->country) <br/>";

echo $student1->sayHello() . "<br/>";
echo $student2->sayHello() . "<br/>";

$class_methods = get_class_methods('Student');
echo "<pre>";
print_r($class_methods);
echo "</pre>";

if(method_exists('Student', 'sayHello')) {
    echo "Method tersedia";
} else {
    echo "Method tidak tersedia";
}
