<?php

// [$n] = fscanf(STDIN, "%d %d");
[$n, $m] = fscanf(STDIN, "%d %d");

$safe_steps = array_fill(1, $n + 1, true);
$as = [];
while([$stdin] = fscanf(STDIN, "%d")) {
	$as[] = $stdin;
}

// 安全な階段に書き込み
foreach ($as as $a) {
	$safe_steps[$a] = false;
}

$mod = pow(10, 9) + 7;

$counts = array_fill(0, $n + 1, 0);
$counts[0] = 1;

for($i = 1; $i <= $n; $i++) {
	if($safe_steps[$i] === true) {
		if($i == 1) {
			$counts[$i] = $counts[$i - 1];
			// 1パターンを引きつぐ
		} else {
			$counts[$i] = ($counts[$i - 1] + $counts[$i - 2]) % $mod;
			// 2パターンを引きつぐ
		}
	}
}

echo $counts[$n] . PHP_EOL;

