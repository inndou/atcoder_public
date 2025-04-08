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
    $anss = [];
    for($j = 0; $j < $n; $j++) {
        $ans = PHP_INT_MAX;
        $visited1s = [];
        $visited2s = [];
        dfs($i, $j, '', [], []);
        if($ans === PHP_INT_MAX) {
            $anss[] = -1;
        } else {
            $anss[] = $ans;
        }
    }
    echo implode(' ', $anss) . PHP_EOL;
}

function dfs($pos, $goal, $string, $visited1s, $visited2s) {
    global $graphs, $length;

    // 再帰完了条件
    if($pos === $goal) {
        if(strrev($string) === $string && strlen($string) < $length) {
            $length = strlen($string);
        }
        return;
    }

    $visited1s[$pos] ??= 0;
    $visited1s[$pos]++;
    $visited2s[$pos] ??= 0;
    $visited2s[$pos]++;

    foreach ($graphs[$pos] as $pos_neighbor => $a) {
        if($visited1s[$pos] >= 1) {
            continue;
        }
        if($a == '-') {
            continue;
        }

        dfs($pos_neighbor, $goal, $string . $a, $visited1s, $visited2s);
    }

    foreach ($graphs[$pos] as $pos_neighbor => $a) {
        if($visited2s[$pos] >= 2) {
            continue;
        }
        if($a == '-') {
            continue;
        }

        dfs($pos_neighbor, $goal, $string . $a, $visited1s, $visited2s);
    }
}