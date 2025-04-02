<?php

[$n, $t] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));

$maps = [];
$count = 1;
for($i = 0; $i < $n; $i++) {
	for ($j = 0; $j < $n; $j++) {
		$maps[$i][$j] = $count;
		$count++;
	}
}

$count_x = [];
$count_y = [];
$count_c1 = 0;
$count_c2 = 0;
foreach ($as as $key => $a) {
	$x = intdiv($a - 1, $n) + 1;
	$y = $a % $n;

	if(isset($count_x[$x]) === true) {
		$count_x[$x]++;
	} else {
		$count_x[$x] = 1;
	}
	if($count_x[$x] === $n) {
		echo $key + 1 . PHP_EOL;
		exit;
	}

	if(isset($count_y[$y]) === true) {
		$count_y[$y]++;
	} else {
		$count_y[$y] = 1;
	}
	if($count_y[$y] === $n) {
		echo $key + 1 . PHP_EOL;
		exit;
	}

	if($a % ($n + 1) === 1) {
		$count_c1++;
	}
	if($count_c1 === $n) {
		echo $key + 1 . PHP_EOL;
		exit;
	}

	if($a % ($n - 1) === 1 && $a != '1' && $a != $n * $n) { // 1,9を除く
		$count_c2++;
	}
	if(($a == 2 || $a == 3) && $n == 2) { // $n == 2の場合、1,2は除外
		$count_c2++;
	}
	if($count_c2 === $n) {
		echo $key + 1 . PHP_EOL;
		exit;
	}
}

echo -1 . PHP_EOL;
