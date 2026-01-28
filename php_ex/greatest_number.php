<?php

$a = 10;
$b = 20;
$c = 30;

if(($a > $b) && ($a > $c)){
  echo "$a is the largest number\n";
} elseif(($b > $a) && ($b > $c)){
  echo "$b is the largest number\n";
} else{
  echo "$c is the largest number\n";
}