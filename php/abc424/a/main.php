<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b, $c] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cnt = 0;
if($a === $b) $cnt++;
if($b === $c) $cnt++;
if($c === $a) $cnt++;

if($cnt >= 1) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}
