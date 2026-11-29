<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$imos = array_fill(0, $n + 1, []);
for($i = 0; $i < $q; $i++) {
    [$l, $r, $x] = fscanf(STDIN, "%d %d %d");
    $imos[$l - 1][$x] ??= 0;
    $imos[$l - 1][$x]++;
    $imos[$r][$x] ??= 0;
    $imos[$r][$x]--;
}

ksort($imos);

$elements = [];
for($i = 0; $i < $n; $i++) {
    foreach ($imos[$i] as $x => $cnt) {
        if($cnt > 0) {
            $elements[$x] ??= 0;
            $elements[$x] += $cnt;
        } if($cnt < 0) {
            $elements[$x] += $cnt;
            if($elements[$x] === 0) {
                unset($elements[$x]);
            }
        }
    }

    echo count($elements) . PHP_EOL;
}