<?php 
class User {
    var $firstName;
    var $lastName;
    var $userName;

    function fullName() {
        return $this->firstName . ' ' . $this->lastName;
    }
}

class Customer extends User {
    var $city;
    var $country;

    function location() {
        return $this->city . ', ' . $this->country; 
    }

    function fullName()
    {
        return $this->firstName . ' ' . $this->lastName . ' (Customer)';
    }
}

$user = new User;
$user->firstName = 'Matius';
$user->lastName = 'Rimbe';

echo $user->fullName() . "<br/>";

$customer = new Customer;
$customer->firstName = 'Ririn';
$customer->lastName = 'Handayani';
$customer->city = 'Mamasa';
$customer->country = 'Indonesia';

echo $customer->fullName() . "<br/>";
echo $customer->location() . "<br/>";

if(is_subclass_of($customer, 'User')) {
    echo "Instance Customer merupakan subclass Class User <br/>";
}

$parents = class_parents($customer);
echo implode(', ', $parents);

