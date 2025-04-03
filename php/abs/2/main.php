<?php

//$ss = str_split(trim(fgets(STDIN)));
$s = trim(fgets(STDIN));


$ans = substr_count($s, '1');
echo $ans . PHP_EOL;

