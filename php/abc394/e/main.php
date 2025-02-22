<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$graphs = [];
$i = 0;
while ($stdin = trim(fgets(STDIN))) {
	$as = str_split($stdin);
    foreach ($as as $j => $a) {
        $graphs[$i][$j] = $a;
    }
    $i++;
}

for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $n; $j++) {
        $ans = PHP_INT_MAX;
        dfs($i, $j, '', []);
        if($ans === PHP_INT_MAX) {
            echo -1 . PHP_EOL;
        } else {
            echo $ans . PHP_EOL;
        }
    }
}

// TODO 2買いの巡回
function dfs($pos, $goal, $string, $visiteds) {
    global $graphs, $ans;

    // 再帰完了条件
    if($pos === $goal) {
        if(strrev($string) === $string && strlen($string) < $ans) {
            $ans = strlen($string);
        }
        return;
    }

    foreach ($graphs[$pos] as $pos_neighbor => $a) {
         dfs($pos_neighbor, $goal, $string . $a, $visiteds);
    }
}