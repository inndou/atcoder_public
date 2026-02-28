<?php

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$s_dists = [];
$j = 0;
$s_rest = '';
for($i = 0; $i < strlen($s); $i++) {
    if($s[$i] === 'A') {
        $s_dists[$j] ??= 0;
        $s_dists[$j]++;
    } else {
        $s_rest .= $s[$i];
        $j++;
    }
}
$t_dists = [];
$j = 0;
$t_rest = '';
for($i = 0; $i < strlen($t); $i++) {
    if($t[$i] === 'A') {
        $t_dists[$j] ??= 0;
        $t_dists[$j]++;
    } else {
        $t_rest .= $t[$i];
        $j++;
    }
}

//print_r($s_dists);
//print_r($t_dists);

if($s_rest !== $t_rest) {
    echo -1 . PHP_EOL;
    return;
}

$ans = 0;
for($k = 0; $k <= strlen($t_rest); $k++) {
    $t_cnt = $t_dists[$k] ?? 0;
    $s_cnt = $s_dists[$k] ?? 0;
    $ans += abs($t_cnt - $s_cnt);
}
echo $ans . PHP_EOL;


