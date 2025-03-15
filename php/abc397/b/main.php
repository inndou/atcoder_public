<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = [];
$j = 0;
for($i = 0; $i < strlen($s);) {
    $char = $s[$i];
    if (($i + $j) % 2 == 0) {
        if ($char == 'i') {
            $i++;
        } else {
            $j++;
        }
    }else {
        if ($char == 'o') {
            $i++;
        } else {
            $j++;
        }
    }
}

if(($i + $j) % 2 == 0) {
    echo $j . PHP_EOL;
} else {
    echo $j + 1 . PHP_EOL;
}
