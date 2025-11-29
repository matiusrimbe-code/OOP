<?php 
class User {
    public $firstName;
    public $lastName;
    public $userName;
    
    protected $regID = 1001;
    private $level = 'Admin';

    public function fullName() {
        return $this->firstName . ' ' . $this->lastName;
    }

    protected function sayProtect() {
        return 'Hello, Protected';
    }

    private function sayPrivate() {
        return 'Hello, Privated';
    }

    public function sayMe () {
        return $this->sayPrivate();
    }

    public function getLevel() {
        return $this->level;
    }
}

class Customer extends User {
    private $level = 'User';

    public function sayParent() {
        return $this->sayProtect();
    }

    public function getLevel() {
        return $this->level;
    }
}

$user = new User;
$user->firstName = 'User';
$user->lastName = 'Matius';

echo $user->fullName() . "<br/>";
echo $user->getLevel() . "<br/>";

$customer = new Customer;
$customer->firstName = 'Customer';
$customer->lastName = 'Matius';

echo $customer->fullName() . "<br/>";
echo $customer->sayParent() . "<br/>";
echo $customer->sayMe() . "<br/>";
echo $customer->getLevel() . "<br/>";

if(is_subclass_of($customer, 'User')) {
    echo "Instance Customer merupakan subclass Class User <br/>";
}

$parents = class_parents($customer);
echo implode(', ', $parents);

