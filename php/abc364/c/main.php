<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x, $y] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));

rsort($as);
rsort($bs);

$a_sum = 0;
for($i = 0; $i < $n; $i++) {
	if($a_sum > $x) {
		break;
	}
	$a_sum += $as[$i];
}

$b_sum = 0;
for($j = 0; $j < $n; $j++) {
	if($b_sum > $y) {
		break;
	}
	$b_sum += $bs[$j];
}

echo min($i, $j) . PHP_EOL;