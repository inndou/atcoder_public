<?php

[$n, $x, $y] = fscanf(STDIN, "%d %d %d");

$abs = [];
while ($stdin = trim(fgets(STDIN))) {
	$abs[] = array_map('intval', explode(' ', $stdin));
}

$dp = [];
$dp[0][0] = 0;
$max = 0;
for($i = 0; $i < $n; $i++) {
	[$a, $b] = $abs[$i];
	foreach($dp as $a_prev => $values) {
		// 追加
		foreach($values as $b_prev => $value) {
			if($a_prev + $a > $x || $b_prev + $b > $y) {
				continue;
			}
			if(isset($dp[$a_prev + $a][$b_prev + $b])) {
				$dp[$a_prev + $a][$b_prev + $b] = max(
					$dp[$a_prev + $a][$b_prev + $b],
					$value + 1
				);
			} else {
				$dp[$a_prev + $a][$b_prev + $b] = $value + 1;
			}
			$max = max($max, $dp[$a_prev + $a][$b_prev + $b]);
		}
	}
}

echo min($max + 1, $n) . PHP_EOL;


