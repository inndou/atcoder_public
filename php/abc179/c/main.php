<?php

 [$n] = fscanf(STDIN, "%d");
// [$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 1; $i < $n; $i++) {
	for($j = $i; $j < $n; $j++) {
		$k = $n - $i * $j;
		if($k <= 0) {
			break;
		}
		if($i === $j) {
			$ans++;
		} else {
			$ans += 2;
		}
	}
}

echo $ans % 998244353 . PHP_EOL;