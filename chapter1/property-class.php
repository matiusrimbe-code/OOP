<?php

class Student {
    var $name;
    var $country = 'None';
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

$class_var = get_class_vars('Student');
echo "<pre>";
print_r($class_var);
echo "</pre>";

if(property_exists('Student', 'name')) {
    echo "Properti tersedia";
} else {
    echo "Properti tidak tersedia";
}
