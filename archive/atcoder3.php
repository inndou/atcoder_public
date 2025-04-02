<?php

// TODO 一度は解決する
fscanf(STDIN, "%s", $t);
//$t = 'abcde';

fscanf(STDIN, "%d", $n);
//$n = 3;

$maps = [];

for($i = 0; $i < $n; $i++){
	$a = fgets(STDIN);
	$as = explode(' ', trim($a));
	$maps[] = array_slice($as, 1);
}

// 深く探索

$cost_min = PHP_INT_MAX;
function hoge($maps, $str, $cost, $t) {
	// 再帰終了条件
	// 未完成
	if($str !== '' && strpos($t, $str) !== 0) {
		return;
	}
	// 完成
	if($t === $str){
		global $cost_min;
		$cost_min = min($cost_min, $cost);
		return;
	}
	// 完成でも未完成でも$mapsがない場合は切り上げる
	if(count($maps) === 0) {
		return;
	}


	$min_maps = array_shift($maps);
	foreach ($min_maps as $min_map_values) {
		// 追加
		recurse($maps, $str . $min_map_values, $cost + 1, $t);
		// 未追加
		recurse($maps, $str, $cost, $t);
	}
}

recurse($maps, '', 0, $t);

if(PHP_INT_MAX === $cost_min) {
	echo -1 . PHP_EOL;
} else {
	echo $cost_min . PHP_EOL;
}

































