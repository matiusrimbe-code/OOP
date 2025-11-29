<?php 
class Student {
    public static $instanceCount = 0;
    public $total;
    public $target;

    // public function __construct($total, $target) {
    //     self::$instanceCount++;
    //     $this->total = $total;
    //     $this->target = $target;
    // }

    public function __construct($args = []) {
        self::$instanceCount++;
        $this->total = $args['total'] ?? $this->total;
        $this->target = $args['target'] ?? $this->target;
    }

    public function __destruct()
    {
        self::$instanceCount--;
    }
}

class Elementary extends Student {
    public $total = 3;
    public $target = 3;
}

class Junior extends Student {
    public $total = 2;
    public $target = 3;
}

class Senior extends Student {
    public $total = 4;
    public $target = 3;
}

$elementary = new Elementary(['total' => 2, 'target' => 1]);
echo "Elementary: " . $elementary->total . "<br/>";
echo "Elementary Target: " . $elementary->target . "<br/>";
$junior = new Junior(['total' => 4, 'target' => 2]);
echo "Junior: " . $junior->total . "<br/>";
echo "Junior Target: " . $junior->target . "<br/>";
unset($elementary);
unset($junior);
$senior = new Senior ();
echo "Senior: " . $senior->total . "<br/>";
echo "Senior Target: " . $senior->target . "<br/>";

echo "Intance Count: " . Student::$instanceCount . "<br/>";