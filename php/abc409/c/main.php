<?php

[$n, $l] = fscanf(STDIN, "%d %d");
//[$n, $s] = fscanf(STDIN, "%d %d");
$ds = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if ($l % 3 !== 0) { // lが3の倍数でない場合
    echo 0 . PHP_EOL;
    exit;
}

$diff = $l / 3;

$dists[0][0] = 1;
$length = 0;
for($i = 1; $i < $n; $i++) {
    $length += $ds[$i - 1];
    $length_tmp = $length % $l;
    $dists[$length_tmp % $diff][intdiv($length_tmp, $diff)] ??= 0;
    $dists[$length_tmp % $diff][intdiv($length_tmp, $diff)]++;
}

$ans = 0;
foreach ($dists as $dist_values) {
    $ans_tmp = 1;
    for($i = 0; $i < 3; $i++) {
        if(!isset($dist_values[$i])) {
            $ans_tmp = 0;
            break;
        }
        $ans_tmp *= $dist_values[$i];
    }
    $ans += $ans_tmp;
}

echo $ans . PHP_EOL;