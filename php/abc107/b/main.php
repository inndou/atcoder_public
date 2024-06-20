<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$as[] = str_split($stdin);
}

// y軸
$ys = [];
$map2 = []; // 入れ替えた配列
foreach($as as $key_y => $values) {
	$has_black = false;
	foreach ($values as $key_x => $value) {
		$map2[$key_x][] = $value;

		if($value === '#') {
			$has_black = true;
		}

	}
	if($has_black === false) {
		$ys[$key_y] = true;
	}
}

// x軸
$xs = [];
foreach($map2 as $key_x => $values) {
	$has_black = false;
	foreach ($values as $key_y => $value) {
		if($value === '#') {
			$has_black = true;
		}
	}
	if($has_black === false) {
		$xs[$key_x] = true;
	}
}

$hoge = '';

for($i = 0; $i < $h; $i++) {
	$has_row = false;
	for($j = 0; $j < $w; $j++) {
		if(isset($ys[$i]) === false && isset($xs[$j]) === false) {
			echo $as[$i][$j];
			$has_row = true;
		}
	}
	if($has_row === true) {
		echo PHP_EOL;
	}
}


















































