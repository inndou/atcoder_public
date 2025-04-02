<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$ws = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

rsort($as);
rsort($ws);

$a_cums = [];
$a_cums[0] = 0;
for($i = 0; $i < $n; $i++) {
    $a_cums[$i + 1] = $a_cums[$i] + $as[$i];
}

$w_cums = [];
$w_cums[0] = 0;
for($i = 0; $i < $m; $i++) {
    $w_cums[$i + 1] = $w_cums[$i] + $ws[$i];
}
$w_pos_positive = 0;
for($i = 0; $i < $m; $i++) {
    if($ws[$i] > 0) {
        $w_pos_positive++;
    }
}

//$w_pos_positive++; // 累積和に調整
$ans = PHP_INT_MIN;
for($i = 1; $i <= $n; $i++) {
    $w_pos_max = min($i, $w_pos_positive);

    $ans = max($ans, $a_cums[$i] + $w_cums[$w_pos_max]);
}

if($ans < 0) {
    $ans = 0;
}
echo $ans . PHP_EOL;























