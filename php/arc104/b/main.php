<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
[$n, $s] = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = 0;
for($i = 0; $i < $n - 1; $i++) {
	$width = 0;
	$char_dists = [
		'A' => 0,
		'T' => 0,
		'C' => 0,
		'G' => 0,
	];
	while (true) {
		// ループ抜け出し条件
		if($i - $width < 0 || $i + 1 + $width >= $n) {
			break;
		}

		$char_left = $s[$i - $width];
		$char_right = $s[$i + 1 + $width];
		$char_dists[$char_left]++;
		$char_dists[$char_right]++;
		if (
			$char_dists['A'] === $char_dists['T'] && $char_dists['C'] === $char_dists['G']
		) {
			$ans++;
		} else {
//			break;
		}
		$width++;
	}
}

echo $ans . PHP_EOL;

