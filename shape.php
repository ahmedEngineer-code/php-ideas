<?php
class shape {
     private $degree = 15 ;
     private $name = "circle";

     public function rotate() {
          echo"rotate........". $this->degree;
     }

     public function playSound() {
          echo "play sound....." . $this->name;
     }
}

$circle = new shape();

$circle->rotate();
$circle->playSound();
?>