<?php

[$n, $q] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$l_pos = 1;
$r_pos = 2;
$dist_sum = 0;
for($i = 0; $i < $q; $i++) {
    [$h, $t_pos] = fscanf(STDIN, "%s %d");

    if($h === 'R') {
        $dist = calcDist($r_pos, $t_pos, $l_pos);
        $r_pos = $t_pos;
    } else {
        $dist = calcDist($l_pos, $t_pos, $r_pos);
        $l_pos = $t_pos;
    }
    $dist_sum += $dist;
}

echo $dist_sum . PHP_EOL;

function calcDist($x, $y, $opposite_pos): int {
    global $n;

    if($x > $y) {
        [$x, $y] = [$y, $x];
    }

    if($x < $opposite_pos && $opposite_pos < $y) {
        $dist = $n - abs($x - $y);
    } else {
        $dist = abs($x - $y);
    }
    return $dist;
}


//$left_pos = 1;
//$right_pos = 2;
//$ans = 0;
//while ($stdin = trim(fgets(STDIN))) {
//	$queries = explode(' ', $stdin);
//
//	$target = intval($queries[1]);
//	if($queries[0] === 'L') {
//		if(
//			$left_pos < $target && $target < $right_pos
//			|| $right_pos < $target && $target < $left_pos
//		) {
//			$ans += abs($left_pos - $target);
//		} else {
//			if(
//				$left_pos < $target && $right_pos < $target && $left_pos < $right_pos // big
//			) {
//				$ans += abs($left_pos - $target + $n);
//			} else if($left_pos > $target && $right_pos > $target && $left_pos > $right_pos // small
//			) {
//				$ans += abs($left_pos - $target - $n);
//			} else { // small
//				$ans += abs($left_pos - $target);
//			}
//		}
//		$left_pos = $target;
//	} else { // move right
//		if(
//			$left_pos < $target && $target < $right_pos
//			|| $right_pos < $target && $target < $left_pos
//		) {
//			$ans += abs($right_pos - $target);
//		} else {
//			if(
//				$left_pos < $target && $right_pos < $target && $left_pos > $right_pos // big
//
//			) {
//				$ans += abs($right_pos - $target + $n);
//			} else if(
//				$left_pos > $target && $right_pos > $target && $left_pos < $right_pos // small
//			) {
//				$ans += abs($right_pos - $target - $n);
//			} else { // small
//				$ans += abs($right_pos - $target);
//			}
//		}
//		$right_pos = $target;
//	}
//}
//echo $ans . PHP_EOL;

