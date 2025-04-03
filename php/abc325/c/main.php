<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}


$dir_ys = [1, 0, -1, 0, 1, -1, -1, 1];
$dir_xs = [0, -1, 0, 1, -1, -1, 1 ,1];

for($i = 0; $i < $h; $i++) {
	for ($j = 0; $j < $w; $j++) {

	}
}





























$dir_ys = [0, -1, -1, -1];
$dir_xs = [-1, 0, -1, 1];

$ans = 0;
$anss = array_fill(0, $h, array_fill(0, $w, 0));
for($i = 0; $i < $h; $i++) {
	for($j = 0; $j < $w; $j++) {
		$pos_cur = $maps[$i][$j];
		if($pos_cur === '#') {
			$has_group = false;
			foreach($dir_ys as $key => $dir_y) {
				$dir_x = $dir_xs[$key];
				if(isset($maps[$i + $dir_y][$j + $dir_x])){
					$pos_around = $maps[$i + $dir_y][$j + $dir_x];
					if($pos_around === '#') {
						$has_group = true;
						break;
					}
				}
			}

			if($has_group === false) {
				$ans++;
				$anss[$i][$j]++;
			}
		}
	}
}

echo $ans . PHP_EOL;