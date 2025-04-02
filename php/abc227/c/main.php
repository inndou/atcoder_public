<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($a = 1; $a <= pow($n, 1 / 3) + 1; $a++) {
	for($b = $a; $b <= $n / $a; $b++) {
		// $a, $b 以上の範囲
		$c_count = intdiv($n, $a * $b) - $b + 1;
		if($c_count > 0) {
			$ans += $c_count;
		} else {
			break;
		}
	}
}

echo $ans . PHP_EOL;
