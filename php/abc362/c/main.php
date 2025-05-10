<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$lrs = [];
while ($stdin = fscanf(STDIN, "%d %d")) {
	$lrs[] = $stdin;
}

$l_sum = 0;
$r_sum = 0;
$xs = [];
foreach ($lrs as [$l, $r]) {
    $l_sum += $l;
    $r_sum += $r;
    $xs[] = $l;
}

if($l_sum <= 0 && 0 <= $r_sum){
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
    exit;
}

$l_sum_tmp = $l_sum;
for($i = 0; $i < $n; $i++){
    if($l_sum_tmp < 0){
        $diff = $lrs[$i][1] - $xs[$i];
        $add =  min(-$l_sum_tmp, $diff);
        $xs[$i] += $add;
        $l_sum_tmp += $add;
    }
}
echo implode(' ', $xs) . PHP_EOL;






//$left_rights = [];
//$left_lefts = [];
//$right_rights = [];
//$right_lefts = [];
//$lefts = [];
//$rights = [];
//$middles = [];
//
//$right_right_sum = 0;
//$right_left_sum = 0;
//$left_right_sum = 0;
//$left_left_sum = 0;
//$middle_right_sum = 0;
//$middle_left_sum = 0;
//foreach ($lrs as $lr) {
//	[$l, $r] = $lr;
//
//	if($r < 0) {
//		$left_right_sum += $r;
//		$left_left_sum += $l;
//		$lefts = $lr;
//		$left_lefts[] = $l;
//		$left_rights[] = $r;
//	} else if($l > 0) {
//		$right_right_sum += $r;
//		$right_left_sum += $l;
//		$rights = $lr;
//		$right_rights[] = $r;
//		$right_lefts[] = $l;
//	} else {
//		$middles[] = $lr;
//		$middle_right_sum += $r;
//		$middle_left_sum += $l;
//	}
//}
//
//$anss = [];
//if($right_left_sum > abs($left_right_sum)) {
//	if ($right_left_sum > abs($left_left_sum) + abs($middle_left_sum)) {
//		echo 'No' . PHP_EOL;
//		exit;
//	}
//
//	foreach ($lrs as $lr) {
//		[$l, $r] = $lr;
//		$balance = $right_left_sum + $left_right_sum;
//		if($r < 0) {
//			$anss[] = $l;
//		} else if($l > 0) {
//			$anss[] = $r;
//		} else {
//			if($balance < 0) {
//				$anss[] = $r;
//			} else if($balance > 0) {
//				$anss[] = $l;
//			} else if($balance === 0) {
//				$anss[] = 0;
//			}
//		}
//	}
//} else {
//	if(abs($left_right_sum) > $right_right_sum + abs($middle_right_sum)) {
//		echo 'No' . PHP_EOL;
//		exit;
//	}
//
//	foreach ($lrs as $lr) {
//		[$l, $r] = $lr;
//		$balance = $right_left_sum + $left_right_sum;
//		if($r < 0) {
//			$anss[] = $l;
//		} else if($l > 0) {
//			$anss[] = $r;
//		} else {
//			if($balance < 0) {
//				$anss[] = $r;
//			} else if($balance > 0) {
//				$anss[] = $l;
//			} else if($balance === 0) {
//				$anss[] = 0;
//			}
//		}
//	}
//}
//
//echo 'Yes' . PHP_EOL;
//echo implode(' ', $anss) . PHP_EOL;





























