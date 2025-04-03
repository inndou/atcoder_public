<?php

[$a, $r, $n] = fscanf(STDIN, "%d %d %d");

$value = $a * pow($r, $n - 1);
if($value > 1000000000) {
	echo 'large' . PHP_EOL;
} else {
	echo $value . PHP_EOL;
}