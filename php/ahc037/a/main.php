<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$abs = [];
while ($stdin = trim(fgets(STDIN))) {
	$abs[] = array_map('intval', explode(' ', $stdin));
}

usort($abs, function($ab1, $ab2) {
	[$a1, $b1] = $ab1;
	[$a2, $b2] = $ab2;
	return $a1 + $b1 <=> $a2 + $b2;
});

function calcAns(): array {
	$ss = [[0, 0]];
	global $edges;
	foreach($edges as $i => $ab_values) {
		[$a_to, $b_to] = $ab_values;

		$min = PHP_INT_MAX;
		foreach($ss as $s_values) {
			[$a_from_tmp, $b_from_tmp] = $s_values;

			if($a_to - $a_from_tmp < 0 || $b_to - $b_from_tmp < 0) {
				continue;
			}
			$dist = abs($a_to - $a_from_tmp) + abs($b_to - $b_from_tmp);
			if($dist < $min) {
				$min = $dist;
				$a_from = $a_from_tmp;
				$b_from = $b_from_tmp;
			}
		}

		$ss[] = [$a_to, $b_to];
		$ans[] = [$a_from, $b_from, $a_to, $b_to];
	}
	return $ans;
}

function calcCost($ans) {
	$cost = 0;
	foreach ($ans as $ans_values) {
		[$a_from, $b_from, $a_to, $b_to] = $ans_values;
		$cost += $a_to - $a_from + $b_to - $b_from;
	}
	return $cost;
}

$cost_before = PHP_INT_MAX;
for($i = 0; $i < 100; $i++) {
	if($i == 0) {
		$ans = calcAns();
		$cost = calcCost($ans);
	} else {
		$index = random_int(0, count($abs) - 1);
		$inserts = [random_int(0, 1000000000), random_int(0, 1000000000)];
//		array_splice($abs, $index + 1, 0, [$inserts]);
		$abs_before = $abs;
		$abs[] = $inserts;
		usort($abs, function($ab1, $ab2) {
			[$a1, $b1] = $ab1;
			[$a2, $b2] = $ab2;
			return $a1 + $b1 <=> $a2 + $b2;
		});
		$ans = calcAns();
		$cost = calcCost($ans);
		if ($cost < $cost_before) {
			// 採用
		} else {
			$abs = $abs_before;
			// 不採用
		}
	}

	if(count($ans) >= $n * 5) {
		break;
	}

	$cost_before = $cost;
}






// 骨組みは上記

echo count($ans) . PHP_EOL;
foreach($ans as $i => $ans_values) {
	echo implode(' ', $ans_values) . PHP_EOL;
}















































