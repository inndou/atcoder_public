<?php

[$n, $l] = fscanf(STDIN, "%d %d");
//[$n, $s] = fscanf(STDIN, "%d %d");
$ds = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($l % 3 !== 0) {
    echo '0' . PHP_EOL;
    exit;
}

$dists = array_fill(0, $l, 0);
$dists[0] = 1;
$sum = 0;
foreach($ds as $d){
    $sum += $d;
    $dists[$sum % $l] += 1;
}
$ans = 0;
for($i = 0; $i < intdiv($l, 3) ; $i++) {
    $value = 1;
    for($j = $i; $j < $l; $j = $j + intdiv($l, 3)) {
        $value *= $dists[$j];
    }
    $ans += $value;
}
echo $ans . PHP_EOL;


//if ($l % 3 !== 0) { // lが3の倍数でない場合
//    echo 0 . PHP_EOL;
//    exit;
//}
//
//$diff = $l / 3;
//
//$dists[0][0] = 1;
//$length = 0;
//for($i = 1; $i < $n; $i++) {
//    $length += $ds[$i - 1];
//    $length_tmp = $length % $l;
//    $dists[$length_tmp % $diff][intdiv($length_tmp, $diff)] ??= 0;
//    $dists[$length_tmp % $diff][intdiv($length_tmp, $diff)]++;
//}
//
//$ans = 0;
//foreach ($dists as $dist_values) {
//    $ans_tmp = 1;
//    for($i = 0; $i < 3; $i++) {
//        if(!isset($dist_values[$i])) {
//            $ans_tmp = 0;
//            break;
//        }
//        $ans_tmp *= $dist_values[$i];
//    }
//    $ans += $ans_tmp;
//}
//
//echo $ans . PHP_EOL;