<?php
class Student {
    // الخصائص (Properties)
    public $name;
    public $email;
    public $age;

    // Constructor (الباني) لتهيئة البيانات
    public function __construct($name, $email, $age) {
        $this->name = $name;
        $this->email = $email;
        $this->age = $age;
    }

    // Method لعرض البيانات
    public function displayInfo() {
        echo "الاسم: " . $this->name . "<br>";
        echo "البريد الإلكتروني: " . $this->email . "<br>";
        echo "العمر: " . $this->age . " سنة<br>";
    }
}

// تجربة الكلاس
$student1 = new Student("ديما ", "deemakh@gmail.com", 23);
$student1->displayInfo();
?>