<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = [];
for($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $maps[] = str_split($s);
}

$cums = array_fill(0, $n + 1, array_fill(0, $n + 1, 0));
for($i = 1; $i < $n + 1; $i++) {
    for($j = 1; $j < $n + 1; $j++) {
        $cnt = 0;
        if($maps[$i - 1][$j - 1] === 'B') {
            $cnt = 1;
        }
        $cums[$i][$j] = $cums[$i][$j - 1] + $cums[$i - 1][$j] - $cums[$i - 1][$j - 1] + $cnt;
    }
}

// TODO 以下作成(15m経過)
for($j = 0; $j < $q; $j++) {
    [$a, $b, $c, $d] = fscanf(STDIN, "%d %d %d %d");
//    $a--; $b--; $c--; $d--;

    $count_ab = countBlack($a - 1, $b - 1, $cums);
    $count_ad = countBlack($a - 1, $d, $cums);
    $count_cb = countBlack($c, $b - 1, $cums);
    $count_cd = countBlack($c, $d, $cums);
    echo $count_cd - $count_ad - $count_cb + $count_ab . PHP_EOL;
}



function countBlack(int $y, int $x, &$cums): int {
    $n = count($cums) - 1;
    $y_rest = ($y + 1) % $n;
    $y_full = intdiv(($y + 1), $n);
    $x_rest = ($x + 1) % $n;
    $x_full = intdiv(($x + 1), $n);

    $area_full = $cums[$n][$n] * $y_full * $x_full;
    $area_vertical = $cums[$n][$x_rest] * $y_full;
    $area_horizontal = $cums[$y_rest][$n] * $x_full;
    $area_rest = $cums[$y_rest][$x_rest];

    return $area_full + $area_vertical + $area_horizontal + $area_rest;
}







// TODO 20250902 若干だけslow

















