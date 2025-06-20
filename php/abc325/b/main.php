<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$wxs = [];
for($i = 0; $i < $n; $i++){
    [$w, $x] = fscanf(STDIN, "%d %d");
    $wxs[] = [$w, $x];
}

$ans = 0;
for ($i = 0; $i < 24; $i++) {
    $sum = 0;
    for($j = 0; $j < $n; $j++) {
        [$w, $x] = $wxs[$j];
        if(($i + $x) % 24 >= 9 && 18 > ($i + $x) % 24){
            $sum += $w;
        }
    }
    $ans = max($ans, $sum);
}
echo $ans . PHP_EOL;

//$cums = array_fill(0, 49, 0);
//for($i = 0; $i  < $n; $i++) {
//    [$w, $x] = fscanf(STDIN, "%d %d");
//    $cums[$x + 9] += $w;
//    $cums[$x + 18] -= $w;
//}
//
//$sum = 0;
//$sums = array_fill(0, 24, 0);
//for($i = 0; $i  <= 48; $i++) {
//    $sum += $cums[$i];
//    $sums[$i % 24] += $sum;
//}
//
//$sum_max = PHP_INT_MIN;
//for($i = 0; $i  < 24; $i++) {
//    $sum_max = max($sum_max, $sums[$i]);
//}
//echo $sum_max . PHP_EOL;
//


//[$n] = fscanf(STDIN, "%d");
////[$n, $m] = fscanf(STDIN, "%d %d");
////$as = explode(' ', trim(fgets(STDIN)));
//
//$wxs = [];
//while ($stdin = trim(fgets(STDIN))) {
//	[$w, $x] = explode(' ', $stdin);
//	$wxs[] = [$w, $x];
//}
//
//$ans = 0;
//for($i = 0; $i < 24; $i++) {
//	$human = 0;
//	foreach($wxs as [$w, $x]) {
//		$hour = $i + $x;
//		if(
//			($hour >= 9 && $hour <= 17) // 1日時
//			|| ($hour >= 33 && $hour <= 41)
//		) {
//			$human += $w;
//		}
//	}
//	$ans = max($ans, $human);
//}
//
//echo $ans . PHP_EOL;
//
