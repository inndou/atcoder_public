<?php

[$h, $w] = fscanf(STDIN, "%d %d");

$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$map_values = str_split( $stdin);
	$maps[] = $map_values;
}


$counts = array_fill(-1, $h, array_fill(-1, $w, 0));
// 上左の端を0にして、範囲外の判定を省略
$counts[0][0] = 1;

$mod = pow(10, 9) + 7;

for($i = 0; $i < $h; $i++) {
	for($j = 0; $j < $w; $j++) { // 今回
		if($i === 0 && $j === 0) {
			continue;
		} else {
			// 黒マス
			if($maps[$i][$j] === '#') {
				$counts[$i][$j] = 0;
			} else {
				$counts[$i][$j] = ($counts[$i - 1][$j] + $counts[$i][$j - 1]) % $mod;
			}
		}
	}
}

echo $counts[$h - 1][$w - 1] . PHP_EOL;
