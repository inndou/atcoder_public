<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

rsort($as, SORT_NUMERIC);
$ans = 0;
for($i = 0; $i < count($as); $i++){
	if($i % 2 == 1){
		$ans += $as[$i];
	}

	if($i / 2 == $n) {
		break;
	}
}

echo $ans . PHP_EOL;



