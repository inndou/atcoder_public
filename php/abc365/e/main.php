<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



$ans = 0;
for($i = 0; $i < $n - 1; $i++) {

	$inner = 0;
	for($j = $i + 1; $j < $n; $j++) {
		if($j === $i + 1) {
			$inner = $as[$j];
			continue;
		}
		$inner = $inner ^ $as[$j];
	}
}
