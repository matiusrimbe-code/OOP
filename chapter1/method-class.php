<?php

class Student {
    var $name;
    var $country = 'None';

    function sayHello() {
        return 'Hello World!';
    }
}

$student1 = new Student;
$student2 = new Student;

echo $student1->country . "<br/>";
echo $student2->country . "<br/>";

$student1->name = "Matius Rimbe";
$student1->country = "Indonesia";
$student2->name = "Ririn Handayani";
$student2->country = "Indonesia";
echo $student1->name . "<br/>";
echo $student2->name . "<br/>";
echo "{$student1->name} ({$student1->country}) MENIKAH dengan {$student2->name} ($student2->country) <br/>";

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
