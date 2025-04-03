<?php

[$s] = fscanf(STDIN, "%s");
[$k] = fscanf(STDIN, "%d");

$ss = str_split($s);
$len_1 = 0;
if(preg_match('/^(1+)/', $s, $matches)) {
	$len_1 = strlen($matches[1]);
}

if($k <= $len_1) {
	echo 1 . PHP_EOL;
} else {
	echo $ss[$len_1] . PHP_EOL;
}

