<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

rsort($as, SORT_NUMERIC);
rsort($bs, SORT_NUMERIC);

$bs_plus = 0;
$bs_plus_box = -1;
for ($i = 0; $i < $n; $i++) {
	$bs_count = $i - $bs_plus;
	if (isset($bs[$bs_count]) && $bs[$bs_count] >= $as[$i]) { // 入る
		// ok
	} else { // 入らない
		$bs_plus++;
		$bs_plus_box = $as[$i];
		if($bs_plus >= 2) {
			echo '-1' . PHP_EOL;
			exit;
		}
	}
}

echo $bs_plus_box . PHP_EOL;



