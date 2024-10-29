<?php

[$n] = fscanf(STDIN, "%d");
$abcs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b, $c] = explode(' ', $stdin);
	$abcs[$a][$b] = $c;
	$abcs[$b][$a] = $c;
}

$n_bit_max = 1 << $n;

$maps = array_fill(0, $n_bit_max, array_fill(0, $n, PHP_INT_MIN));

// すべての街の初期化
for ($j = 0; $j < $n; $j++) {
	$costs[1 << $j][$j] = 0;
}

for($i_bit = 0; $i_bit < $n_bit_max; $i_bit++) {
	for($j = 0; $j < $n; $j++) { // 前
		$cost_prev = $maps[$i_bit][$j];

		if ($cost_prev === PHP_INT_MIN) {
			continue;
		}

		for($k = 0; $k < $n; $k++) { // 後
			// 巡回済み
			if(
				($i_bit & (1 << $k)) > 0
				// TODO
				|| $j === $k
			) {
				continue;
			}

			// 道がない
			if(isset($abcs[$j + 1][$k + 1]) === false){
				continue;
			}

			$maps[$i_bit | 1 << $k][$k] = max(
				$maps[$i_bit | 1 << $k][$k],
				$cost_prev + $abcs[$j + 1][$k + 1]
			);
		}
	}
}

$ans = 0;
for ($i_bit = 0; $i_bit < $n_bit_max; $i_bit++) {
	for ($j = 0; $j < $n; $j++) {
		$ans = max($ans, $maps[$i_bit][$j]);
	}
}
echo $ans . PHP_EOL;
