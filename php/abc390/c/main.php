<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$x_min = PHP_INT_MAX;
$x_max = PHP_INT_MIN;
$y_min = PHP_INT_MAX;
$y_max = PHP_INT_MIN;

$maps = [];
$y = 0;
while ($stdin = trim(fgets(STDIN))) {
	$ss = str_split($stdin);
    foreach($ss as $key => $s) {
        if($s === '#') {
            $x_min = min($x_min, $key);
            $x_max = max($x_max, $key);
            $y_min = min($y_min, $y);
            $y_max = max($y_max, $y);
        }
    }
    $maps[] = $ss;
    $y++;
}

for($i = $x_min; $i <= $x_max; $i++) {
    for($j = $y_min; $j <= $y_max; $j++) {
        if($maps[$j][$i] !== '#' && $maps[$j][$i] !== '?') {
            echo 'No' . PHP_EOL;
            exit;
        }
    }
}

echo 'Yes' . PHP_EOL;



