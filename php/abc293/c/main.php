<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = array_map('intval', explode(' ', $stdin));
}


function run($y, $x, $point_hists, $ans){
	global $h, $w, $maps;

	// 再起完了条件
	if($y > $h || $x > $w) {
		return $ans; // 範囲外
	}
	$point = $maps[$y - 1][$x - 1];
	if(isset($point_hists[$point]) === true) {
		return $ans; // 重複あり
	}
	$point_hists[$point] = true;
	if($y === $h && $x === $w) {
		return $ans + 1; // ゴール
	}

	$ans = run($y + 1, $x, $point_hists, $ans);
	$ans = run($y, $x + 1, $point_hists, $ans);

	unset($point_hists[$point]);

	return $ans;
}

echo run(1, 1, [],0) . PHP_EOL;

