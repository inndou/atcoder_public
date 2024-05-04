<?php

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");

$ss = str_split($s);
$ts = str_split($t);

$ans = [];
for($i = 0; $i < count($ss); $i++) {
	for($j = $i; $j < count($ts); $j++) {
		if($ss[$i] === $ts[$j]) {
			$ans[] = $j + 1;
			$ts[$j] = ''; // 重複を避けるため
			break;
		}
	}
}

echo implode(' ', $ans) . PHP_EOL;
