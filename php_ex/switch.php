<?php

$a=85;

switch($a){
  case ($a>=90):
    echo "A";
    break;
  case ($a>=70):
    echo "B";
    break;
  case ($a>=50):
    echo "C";
    break;
  default:
    echo "F";
}