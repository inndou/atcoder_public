<?php


[$a, $m, $l, $r] = fscanf(STDIN, "%d %d %d %d");

if ($a < $l) {
    if(($l - $a) % $m === 0) {
        echo intdiv($r - $a, $m) - intdiv($l - $a, $m) + 1 . PHP_EOL;
    } else {
        echo intdiv($r - $a, $m) - intdiv($l - $a, $m) . PHP_EOL;
    }
} else if($a > $r) {
    if(($a - $r) % $m === 0) {
        echo intdiv($a - $l, $m) - intdiv($a - $r, $m) + 1 . PHP_EOL;
    } else {
        echo intdiv($a - $l, $m) - intdiv($a - $r, $m) . PHP_EOL;
    }
} else {
    echo intdiv($a - $l, $m) + intdiv($r - $a, $m) + 1 . PHP_EOL;
}



//if($l > $a) {
//    $ans = intdiv(($r - $a), $m) - intdiv(($l - $a - 1), $m);
//} else if($r < $a) {
//    $ans = intdiv(($a - $l), $m) - intdiv(($a - $r - 1), $m);
//} else {
//    $ans = intdiv(($a - $l), $m) + intdiv(($r - $a), $m) + 1;
//}
//
//echo $ans . PHP_EOL;
////echo strlen(PHP_INT_MAX) . PHP_EOL;


//if($l < $a && $a < $r) {
//	$t1 = intdiv(($r - $a), $m);
//	$t2 = intdiv(($l - $a), $m);
//	$ans = $t1 - $t2 + 1;
//} else if($l - $a > 0) {
//	$t1 = intdiv(($r - $a), $m);
//	$t2 = intdiv(($l - $a - 1), $m);
//	$ans = $t1 - $t2;
//} else {
//	$t1 = intdiv(($r - $a + 1), $m);
//	$t2 = intdiv(($l - $a), $m);
//	$ans = -($t2 - $t1);
//}
//
//echo $ans . PHP_EOL;


// TODO 20251206 l <=  a + k * m <= r から 変形してkを求める



































