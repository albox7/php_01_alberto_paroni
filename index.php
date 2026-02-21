<?php


$num = 100;
$fl = 20.4;
$str = "pippo";
$boo = true;

echo '<pre>' , var_dump($num) , '</pre>';
echo '<pre>' , var_dump($fl) , '</pre>';
echo '<pre>' , var_dump($str) , '</pre>';
echo '<pre>' , var_dump($boo) , '</pre>';

define('NUM', $num);
define('FL', $fl);
define('STR', $str);
define('BOO', $boo);


?>