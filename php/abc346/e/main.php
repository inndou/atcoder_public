<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $m] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$taxs = [];
for($i = 0; $i < $m; $i++) {
    [$t, $a, $x] = fscanf(STDIN, "%d %d %d");
    $taxs[] = [$t, $a, $x];
}

$colors = [];
$h_visiteds = array_fill(1, $h, false);
$h_filled_cnt = 0;
$w_visiteds = array_fill(1, $w, false);
$w_filled_cnt = 0;
for($i = $m - 1; $i >= 0; $i--) {
    [$t, $a, $x] = $taxs[$i];

    if($t === 1) {
        if($h_visiteds[$a] === true) continue;
        $h_visiteds[$a] = true;
        $colors[$x] ??= 0;
        $colors[$x] += $w - $h_filled_cnt;
        $w_filled_cnt++;
    } else {
        if($w_visiteds[$a] === true) continue;
        $w_visiteds[$a] = true;
        $colors[$x] ??= 0;
        $colors[$x] += $h - $w_filled_cnt;
        $h_filled_cnt++;
    }
}

$not_zero_cnt = 0;
$ans_cnt = 0;
foreach($colors as $color => $cnt) {
    if($cnt === 0) continue;
    if($color !== 0) {
        $not_zero_cnt += $cnt;
        $ans_cnt++;
    }
}
$zero_cnt = $h * $w - $not_zero_cnt;

ksort($colors);
if($zero_cnt === 0) {
    echo $ans_cnt . PHP_EOL;
} else {
    echo $ans_cnt + 1 . PHP_EOL;
    echo "0 {$zero_cnt}" . PHP_EOL;
}
foreach($colors as $color => $cnt) {
    if($color === 0) continue;
    if($cnt === 0) continue;
    echo "{$color} {$cnt}". PHP_EOL;
}












