<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$anss = [];
function dfsA(int $depth, int $x) {
    global $repunits;

    // 再帰完了条件
    if($depth === 0) {
        $repunits[] = $x;
        return;
    }

    if($x % 2 === 0) {
        dfsA($depth - 1, intdiv($x, 2));
        dfsA($depth - 1, intdiv($x, 2));
    } else {
        dfsA($depth - 1, intdiv($x, 2));
        dfsA($depth - 1, intdiv($x, 2) + 1);
    }
}

dfsA($n, $k);

$ans = 0;
function dfsB(array $array) {
    global $inversion;

    // 再帰完了条件
    $count = count($array);
    if($count === 1) {
        return;
    }

    // 集計
    $inversion = max($inversion, max($array) - min($array));

    $array_0s = array_slice($array, 0, intdiv($count, 2));
    $array_1s = array_slice($array, intdiv($count, 2));

    dfsB($array_0s);
    dfsB($array_1s);
}

dfsB($anss);

echo $ans . PHP_EOL;
echo implode(" ", $anss) . PHP_EOL;
