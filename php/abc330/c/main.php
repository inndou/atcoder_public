<?php

// TODO 6/7 〇

[$d] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = PHP_INT_MAX;
for ($x = 0; $x * $x < $d; ++$x) {
    $y = intval(sqrt(abs($x * $x - $d)));

    $ans = min($ans, abs($x * $x + ($y) ** 2 - $d));
    $ans = min($ans, abs($x * $x + ($y + 1) ** 2 - $d));
    $ans = min($ans, abs($x * $x + ($y - 1) ** 2 - $d));
}

echo $ans . PHP_EOL;



//$ans = PHP_INT_MAX;
//for($x = 0; $x < 2 * 10 ** 6; $x++) {
//    $y = intval(sqrt(abs($x ** 2 - $d)));
//    $ans = calculateAns($x, $y, $d, $ans);
//    $ans = calculateAns($x, $y + 1, $d, $ans);
//    $ans = calculateAns($x, $y - 1, $d, $ans);
//}
//
//function calculateAns($x, $y, $d, $ans){
//    $ans = min($ans, abs($x ** 2 + $y ** 2 - $d));
//    return $ans;
//}
//
//echo $ans . PHP_EOL;















//$max = pow(10, 6) * 2;
////$max = 10;
//
//$ys = [];
//for($i = 0; $i <= $max; $i++){
//    $ys[] = $i * $i;
//}
//
//$ans = PHP_INT_MAX;
//for($i = 0; $i <= $max; $i++){
//    $ok = -1;
//    $ng = $max;
//    while ($ng - $ok > 1) {
//        $mid = intdiv($ng + $ok, 2);
//        if ($i * $i + $ys[$mid] < $d) {
//            $ok = $mid;
//        } else {
//            $ng = $mid;
//        }
//    }
//
//    if(isset($ys[$ok]) && isset($ys[$ok + 1])) {
//        $ans =  min($ans, abs($i * $i + $ys[$ok] - $d), abs($i * $i + $ys[$ok + 1] - $d));
//    } else if(isset($ys[$ok + 1])) {
//        $ans =  min($ans, abs($i * $i + $ys[$ok + 1] - $d));
//    } else if(isset($ys[$ok])) {
//        $ans =  min($ans, abs($i * $i + $ys[$ok] - $d));
//    } else {
//        $ans =  min($ans, abs($i * $i + $ys[$ok + 1] - $d));
//    }
//}
//echo $ans . PHP_EOL;
