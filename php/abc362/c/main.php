<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$lrs = [];
while ($stdin = fscanf(STDIN, "%d %d")) {
	$lrs[] = $stdin;
}


$left_rights = [];
$left_lefts = [];
$right_rights = [];
$right_lefts = [];
$lefts = [];
$rights = [];
$middles = [];

$right_right_sum = 0;
$right_left_sum = 0;
$left_right_sum = 0;
$left_left_sum = 0;
$middle_right_sum = 0;
$middle_left_sum = 0;
foreach ($lrs as $lr) {
	[$l, $r] = $lr;

	if($r < 0) {
		$left_right_sum += $r;
		$left_left_sum += $l;
		$lefts = $lr;
		$left_lefts[] = $l;
		$left_rights[] = $r;
	} else if($l > 0) {
		$right_right_sum += $r;
		$right_left_sum += $l;
		$rights = $lr;
		$right_rights[] = $r;
		$right_lefts[] = $l;
	} else {
		$middles[] = $lr;
		$middle_right_sum += $r;
		$middle_left_sum += $l;
	}
}

$anss = [];
if($right_left_sum > abs($left_right_sum)) {
	if ($right_left_sum > abs($left_left_sum) + abs($middle_left_sum)) {
		echo 'No' . PHP_EOL;
		exit;
	}

	foreach ($lrs as $lr) {
		[$l, $r] = $lr;
		$balance = $right_left_sum + $left_right_sum;
		if($r < 0) {
			$anss[] = $l;
		} else if($l > 0) {
			$anss[] = $r;
		} else {
			if($balance < 0) {
				$anss[] = $r;
			} else if($balance > 0) {
				$anss[] = $l;
			} else if($balance === 0) {
				$anss[] = 0;
			}
		}
	}
} else {
	if(abs($left_right_sum) > $right_right_sum + abs($middle_right_sum)) {
		echo 'No' . PHP_EOL;
		exit;
	}

	foreach ($lrs as $lr) {
		[$l, $r] = $lr;
		$balance = $right_left_sum + $left_right_sum;
		if($r < 0) {
			$anss[] = $l;
		} else if($l > 0) {
			$anss[] = $r;
		} else {
			if($balance < 0) {
				$anss[] = $r;
			} else if($balance > 0) {
				$anss[] = $l;
			} else if($balance === 0) {
				$anss[] = 0;
			}
		}
	}
}

echo 'Yes' . PHP_EOL;
echo implode(' ', $anss) . PHP_EOL;





























