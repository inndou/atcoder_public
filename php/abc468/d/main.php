<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$s_len = strlen($s);

$ans = 0;
for($i = 0; $i < $s_len; $i++) {
    $dists = [];
    $even = 0;
    $odd = 0;
    $start = $s[$i];
    $dists[$start] = 1;
    $odd++;
    for($j = $i + 1; $j < $s_len; $j++) {
        $end = $s[$j];
        $dists[$end] ??= 0;
        $dists[$end]++;
        if($dists[$end] % 2 === 0) {
            $even++;
            if($j !== $i + 1) {
                $odd--;
            }
        } else {
            $odd++;
            if($j !== $i + 1) {
                $even--;
            }
        }
        if($odd <= 2) {
            $ans ++;
        }
    }
}
echo $ans . PHP_EOL;
