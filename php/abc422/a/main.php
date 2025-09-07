<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$first, $second] = explode("-", $s);

if($second !== '8') {
    $second++;
} else {
    if($first !== '8') {
        $first++;
        $second = '1';
    }
}

echo $first . "-" . $second . PHP_EOL;
