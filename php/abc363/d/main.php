<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max = 10000;
$cnt = 1;
for($j = 0; $j < $max; $j++) {
    if(strval($j) === strrev($j)) {
        echo "{$cnt}:{$j}" . PHP_EOL;
        $cnt++;
    }
    if($cnt > $n + 10) {
        break;
    }
}





//$digits = [
//	10,
//	10,
//	100,
//	100,
//	1000,
//	1000,
//	10000,
//	10000,
//	100000,
//	100000,
//	1000000,
//	1000000,
//	10000000,
//	10000000,
//	100000000,
//	100000000,
//	1000000000,
//	1000000000,
//	10000000000,
//	10000000000,
//	100000000000,
//	100000000000,
//	1000000000000,
//	1000000000000,
//	10000000000000,
//	10000000000000,
//	100000000000000,
//	100000000000000,
//	1000000000000000,
//	1000000000000000,
//	10000000000000000,
//	10000000000000000,
//	100000000000000000,
//	100000000000000000,
//	1000000000000000000,
//	1000000000000000000,
//	10000000000000000000,
//	10000000000000000000,
//];
//
//$digit_dists[0] = $digits[0];
//for($i = 1; $i < count($digits); $i++) {
//	$digit_dists[$i] = $digit_dists[$i - 1] + $digits[$i];
//}
//
//$digit_dist_before = 0;
//foreach($digit_dists as $key => $digit_dist){
//	if($n <= $digit_dist){
//		$digit_dist_after = $digit_dist;
//		break;
//	}
//	$digit_dist_before = $digit_dist;
//}
//
//$n_ans = $n - $digit_dist_before;
//
//$ans_half = $n_ans + pow(10, intdiv($key, 2)) ;
//
//$hoge = '';

































