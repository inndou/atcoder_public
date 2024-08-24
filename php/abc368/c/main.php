<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$hs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$t = 0;
for($i = 0; $i < $n; $i++) {
	$h = $hs[$i];
	$rest = $h % 5;
	$multi = intdiv($h, 5);

	$t += $multi * 3;

	if($t % 3 === 0) {
		if ($rest === 0) {
			$t += 0;
		} else if ($rest === 1) {
			$t += 1;
		} else if ($rest === 2) {
			$t += 2;
		} else {
			$t += 3;
		}
	} else if($t % 3 === 1) {
		if ($rest === 0) {
			$t += 0;
		} else if ($rest === 1) {
			$t += 1;
		} else {
			$t += 2;
		}
	} else {
		if ($rest === 0) {
			$t += 0;
		} else if ($rest === 4) {
			$t += 2;
		} else {
			$t += 1;
		}
	}
}

echo $t . PHP_EOL;

