<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$tmp = [
    'red' => 'SSS',
    'blue' => 'FFF',
    'green' => 'MMM'
];

if(isset($tmp[$s]) === true) {
    echo $tmp[$s] . PHP_EOL;
} else {
    echo 'Unknown' . PHP_EOL;
}

