<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $p, $q, $r] = fscanf(STDIN, "%d %d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$p_sum = 0;
$q_sum = 0;
$r_sum = 0;
$y = 0;
$z = 0;
$w = 0;
for($x = 0; $x < $n; $x++) {
    if($x > 0) {
        $p_sum -= $as[$x - 1];
    }
    // $yを進める
    while ($y < $n && $p_sum < $p) {
        $p_sum += $as[$y];
        $q_sum -= $as[$y];
        $y++;
    }
    // $zを進める
    while ($z < $n && $q_sum < $q) {
        $q_sum += $as[$z];
        $r_sum -= $as[$z];
        $z++;
    }
    // $wを進める
    while ($w < $n && $r_sum < $r) {
        $r_sum += $as[$w];
        $w++;
    }

    if($y < $x) {
        $y++;
    }
    if($z < $x) {
        $z++;
    }
    if($w < $x) {
        $w++;
    }

    if($p_sum == $p && $q_sum == $q && $r_sum == $r) {
        echo 'Yes' . PHP_EOL;
        exit();
    }
}

echo 'No' . PHP_EOL;
