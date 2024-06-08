<?php


[$n] = fscanf(STDIN, "%d");


$memo = [];
function carpet($n) {
	global $memo;
	// 再帰完了条件
	if($n === 0) {
		return '#';
	}

	$maps = [];
	for($i = 0; $i < 3; $i++) {
		for($j = 0; $j < 3; $j++) {
			if($i === 1 && $j === 1) {
				if($n === 1) {
					$maps[$i][$j] = '.';
				} else {
					$maps[$i][$j] = array_fill(0, 2*$n-1, array_fill(0, 2*$n-1, '.'));
				}
			} else {
				if(isset($memo[$n - 1]) === true) {
					$maps[$i][$j] = $memo[$n - 1];
				} else {
					$memo[$n - 1] = carpet($n - 1);
					$maps[$i][$j] = $memo[$n - 1];
				}
			}
		}
	}
	$new_maps = $maps;
	if($n > 1) {
		for ($i = 0; $i < pow(3, $n - 1); $i++) {
			for ($j = 0; $j < pow(3, $n - 1); $j++) {
				for ($k = 0; $k < 3; $k++) {
					for ($l = 0; $l < 3; $l++) {
						$new_maps[3 * $i + $k][3 * $j + $l] = $maps[$i][$j][$k][$l];
					}
				}
			}
		}
	}

	return $new_maps;
}

$maps = carpet($n);
for($i = 0; $i < pow(3, $n); $i++) {
	for($j = 0; $j < pow(3, $n); $j++) {
		echo $maps[$i][$j];
	}
	echo PHP_EOL;
}


