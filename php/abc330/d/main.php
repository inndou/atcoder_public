<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
$horizontal_circle_cnts = array_fill(0, $n, 0);
for($i = 0; $i < $n; $i++) {
    $stdin = trim(fgets(STDIN));
	$s_tmps = str_split($stdin);
    for($j = 0; $j < $n; $j++) {
        if($s_tmps[$j] === 'o') {
            $horizontal_circle_cnts[$i]++;
        }
    }

    $maps[] = $s_tmps;
}

$vertical_circle_cnts = array_fill(0, $n, 0);
for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $n; $j++) {
        if($maps[$j][$i] === 'o') {
            $vertical_circle_cnts[$i]++;
        }
    }
}

//var_dump($maps);
//var_dump($horizontal_circle_cnts);
//var_dump($vertical_circle_cnts);

$ans = 0;
foreach ($vertical_circle_cnts as $x => $x_cnt) {
    foreach ($horizontal_circle_cnts as $y => $y_cnt) {
//        if($maps[$y][$x] !== 'o') continue;
        $ans += ($y_cnt - 1) * ($x_cnt - 1);
    }
}


echo $ans . PHP_EOL;
