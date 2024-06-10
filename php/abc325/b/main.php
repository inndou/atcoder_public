<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$wxs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$w, $x] = explode(' ', $stdin);
	$wxs[] = [$w, $x];
}

$ans = 0;
for($i = 0; $i < 24; $i++) {
	$human = 0;
	foreach($wxs as [$w, $x]) {
		$hour = $i + $x;
		if(
			($hour >= 9 && $hour <= 17) // 1日時
			|| ($hour >= 33 && $hour <= 41)
		) {
			$human += $w;
		}
	}
	$ans = max($ans, $human);
}

echo $ans . PHP_EOL;

