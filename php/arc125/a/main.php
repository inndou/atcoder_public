<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$ss = array_map('intval', explode(' ', trim(fgets(STDIN))));
$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$first_bit = $ss[0];
$second_bit_dist = PHP_INT_MAX;
for($i = 0; $i < $n; $i++) {
	if($ss[$i] !== $first_bit) {
		$second_bit_dist = min(
			$second_bit_dist,
			$i,
			$n - $i
		);
	}
}


$ans = 0;
$is_passed_second_bit = false;
$bit_before = $first_bit;
for($i = 0; $i < $m; $i++) {
	if($is_passed_second_bit === false) {
		if ($ts[$i] !== $first_bit) {
			if($second_bit_dist === PHP_INT_MAX) {
				echo -1 . PHP_EOL;
				exit;
			}
			$ans += $second_bit_dist;
			$is_passed_second_bit = true;
		}
	} else {
		if($bit_before !== $ts[$i]) {
			$ans++;
		}
	}
	$ans++;
	$bit_before = $ts[$i];
}

if($ans === 0) {
	echo -1 . PHP_EOL;
	exit;
}
echo $ans . PHP_EOL;
