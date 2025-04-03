<?php


//[$n] = fscanf(STDIN, "%d");
[$t, $n] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$cycle = 100 + $t;  // 周期

// 1周期分だけ作成
$map_tmps = array_fill(0, $cycle, true);
for ($x = 0; $x < 100; $x++) {
	$map_tmps[intval($cycle * $x / 100)] = false;
}

// trueのインデックスを抽出
$count_position_at_cycles = [];
for ($i = 0; $i < $cycle; $i++) {
	if ($map_tmps[$i] === true) {
		$count_position_at_cycles[] = $i;
	}
}

$cycle_count = intdiv($n - 1, $t); // 初回の周期はは1少ない
$count = ($n - 1) % $t;

$ans = $cycle * $cycle_count + $count_position_at_cycles[$count];
echo $ans . PHP_EOL;

