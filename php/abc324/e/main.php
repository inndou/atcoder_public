<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t] = fscanf(STDIN, "%d %s");
//$as = explode(' ', trim(fgets(STDIN)));
$ss = [];
while ($stdin = trim(fgets(STDIN))) {
	$ss[] = $stdin;
}

$forwards = array_fill(0, $n, 0);
$backwards = array_fill(0, $n, 0);
for($i = 0; $i < $n; $i++) {
    $s = $ss[$i];
    $k = 0;
    for($j = 0; $j < strlen($s); $j++) {
        if($k < strlen($t) && $s[$j] === $t[$k]) {
            $k++;
            $forwards[$i]++;
        }
    }
    $k = strlen($t) - 1;
    for($j = strlen($s) - 1; $j >= 0; $j--) {
        if($k >= 0 && $s[$j] === $t[$k]) {
            $k--;
            $backwards[$i]++;
        }
    }
}

$backward_cnts = array_fill(0, strlen($t) + 1, 0);
for($i = 0; $i < $n; $i++) {
    if(isset($backward_cnts[$backwards[$i]]) === true) {
        $backward_cnts[$backwards[$i]]++;
    } else {
        $backward_cnts[$backwards[$i]] = 1;
    }
}

ksort($backward_cnts);

$backward_cnt_cums = array_fill(0, strlen($t) + 1, 0);
$backward_cnt_cums[strlen($t)] = $backward_cnts[strlen($t)] ?? 0;
for($i = strlen($t) - 1; $i >= 0; $i--) {
    $backward_cnt_cums[$i] = $backward_cnt_cums[$i + 1] + $backward_cnts[$i];
}

$backward_cnt_cum_fills = array_fill(0, strlen($t) + 1, 0);
$cnt_pre = 0;
for($i = 0; $i < strlen($t) + 1; $i++) {
    if(isset($backward_cnt_cums[$i])) {
        $backward_cnt_cum_fills[$i] = $backward_cnt_cums[$i];
        $cnt_pre = $backward_cnt_cums[$i];
    } else {
        $backward_cnt_cum_fills[$i] = $cnt_pre;
    }
}

$ans = 0;
foreach($forwards as $key => $forward) {
    $ans += $backward_cnt_cum_fills[strlen($t) - $forward];
}

echo $ans . PHP_EOL;


// 20250826 TODO 後半の実装に大きく時間を取られる(二分探索の前処理部分)