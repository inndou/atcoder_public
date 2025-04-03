<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$grids = [];
while ($stdin = trim(fgets(STDIN))) {
	$grids[] = array_map('intval', str_split($stdin));
}

$max = PHP_INT_MIN;
for($y = 0; $y < $n; $y++) {
	for($x = 0; $x < $n; $x++) {
		// n買い進む
		$max = max($max, selectStr('U', $y, $x, $grids, $n));
		$max = max($max, selectStr('D', $y, $x, $grids, $n));
		$max = max($max, selectStr('R', $y, $x, $grids, $n));
		$max = max($max, selectStr('L', $y, $x, $grids, $n));
		$max = max($max, selectStr('UR', $y, $x, $grids, $n));
		$max = max($max, selectStr('DR', $y, $x, $grids, $n));
		$max = max($max, selectStr('DL', $y, $x, $grids, $n));
		$max = max($max, selectStr('UL', $y, $x, $grids, $n));
	}
}

echo $max . PHP_EOL;

function selectStr($dir, &$y, &$x, &$grids, &$n): int {

	$str = '';
	for($k = 0; $k < $n; $k++) {

		$y_plus = ($y + $k + $n) % $n;
		$y_minus = ($y - $k + $n) % $n;
		$x_plus = ($x + $k + $n) % $n;
		$x_minus = ($x - $k + $n) % $n;
		switch ($dir) {
			case 'U':
				$y_tmp = $y_plus;
				$x_tmp = $x;
				break;
			case 'D':
				$y_tmp = $y_minus;
				$x_tmp = $x;
				break;
			case 'R':
				$y_tmp = $y;
				$x_tmp = $x_plus;
				break;
			case 'L':
				$y_tmp = $y;
				$x_tmp = $x_minus;
				break;
			case 'UR':
				$y_tmp = $y_plus;
				$x_tmp = $x_plus;
				break;
			case 'DR':
				$y_tmp = $y_minus;
				$x_tmp = $x_plus;
				break;
			case 'DL':
				$y_tmp = $y_minus;
				$x_tmp = $x_minus;
				break;
			case 'UL':
				$y_tmp = $y_plus;
				$x_tmp = $x_minus;
				break;
			default:
				throw new Exception('Invalid Dir');
		}

		$str .= $grids[$y_tmp][$x_tmp];
	}
	return intval($str);
}




