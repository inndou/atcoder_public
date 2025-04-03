<?php


[$a, $m, $l, $r] = fscanf(STDIN, "%d %d %d %d");



if($l < $a && $a < $r) {
	$t1 = intdiv(($r - $a), $m);
	$t2 = intdiv(($l - $a), $m);
	$ans = $t1 - $t2 + 1;
} else if($l - $a > 0) {
	$t1 = intdiv(($r - $a), $m);
	$t2 = intdiv(($l - $a - 1), $m);
	$ans = $t1 - $t2;
} else {
	$t1 = intdiv(($r - $a + 1), $m);
	$t2 = intdiv(($l - $a), $m);
	$ans = -($t2 - $t1);
}

echo $ans . PHP_EOL;



































