<?php


[$n] = fscanf(STDIN, "%d");

$maps = [];
$as = [];
for($i = 0; $i < $n; $i++) {
	[$a, $c] = fscanf(STDIN, "%d %d");
	$maps[] = [$a, $c, $i + 1]; // カード番号も含む
	$as[] = $a;
}

array_multisort($as, SORT_DESC, SORT_NUMERIC, $maps);

$c_min_prev = PHP_INT_MAX;
$c_min_cur = PHP_INT_MAX;
$a_prev = null;
$ans = [];

foreach ($maps as $key => $values) {
	$a_cur = $values[0];
	$c_cur = $values[1];

	// $aが変化した場合、$c_min_curを考慮する
	if($a_cur !== $a_prev) {
		$c_min_prev = min($c_min_prev, $c_min_cur);
	}
	$c_min_cur = min($c_min_cur, $values[1]); // これは次に使用する


	if($c_cur <= $c_min_prev) {
		$ans[] = $values[2];
	}

	$a_prev = $a_cur;
}

sort($ans, SORT_NUMERIC);

echo count($ans) . PHP_EOL;
echo implode(' ', $ans) . PHP_EOL;







