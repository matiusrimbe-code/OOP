<?php 
class Programmer {
    public static function makeSystem() {
        echo "Start Coding <br/>";
    }
}

class AmateurProgrammer extends Programmer {
    public static function makeSystem()
    {
        echo "Read Documentation <br/>";
        echo parent::makeSystem();
        echo "Clean Up Mess <br/>";
    }
}

Programmer::makeSystem();
AmateurProgrammer::makeSystem();

class Image {
    public static $resizeImage = true;

    public static function geometry() {
        echo "760x300 <br/>";
    }
}

class PhotoProfile extends Image {
    public static function geometry()
    {
        if(self::$resizeImage) {
            echo "50x50 <br/>";
        } else {
            echo parent::geometry();
        }
    }
}

Image::geometry();
PhotoProfile::geometry();

Image::$resizeImage = false;
PhotoProfile::geometry();