<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
$w = 0;
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
	$w++;
}
$h = $n;

for($i = 0; $i < $h; $i++) {
	for($j = 0; $j < $w; $j++) {
		// 縦
		if(
			isset($maps[$i][$j])
			&& isset($maps[$i + 1][$j])
			&& isset($maps[$i + 2][$j])
			&& isset($maps[$i + 3][$j])
			&& isset($maps[$i + 4][$j])
			&& isset($maps[$i + 5][$j])
		) {
			$cnt = 0;
			if($maps[$i][$j] === '#') $cnt++;
			if($maps[$i + 1][$j] === '#') $cnt++;
			if($maps[$i + 2][$j] === '#') $cnt++;
			if($maps[$i + 3][$j] === '#') $cnt++;
			if($maps[$i + 4][$j] === '#') $cnt++;
			if($maps[$i + 5][$j] === '#') $cnt++;
		}
		if($cnt >= 4) {
			echo 'Yes' . PHP_EOL;
			exit;
		}

		// 横
		if(
			isset($maps[$i][$j])
			&& isset($maps[$i][$j + 1])
			&& isset($maps[$i][$j + 2])
			&& isset($maps[$i][$j + 3])
			&& isset($maps[$i][$j + 4])
			&& isset($maps[$i][$j + 5])
		) {
			$cnt = 0;
			if($maps[$i][$j] === '#') $cnt++;
			if($maps[$i][$j + 1] === '#') $cnt++;
			if($maps[$i][$j + 2] === '#') $cnt++;
			if($maps[$i][$j + 3] === '#') $cnt++;
			if($maps[$i][$j + 4] === '#') $cnt++;
			if($maps[$i][$j + 5] === '#') $cnt++;

		}
		if($cnt >= 4) {
			echo 'Yes' . PHP_EOL;
			exit;
		}

		// 斜め下がり
		if(
			isset($maps[$i][$j])
			&& isset($maps[$i + 1][$j + 1])
			&& isset($maps[$i + 2][$j + 2])
			&& isset($maps[$i + 3][$j + 3])
			&& isset($maps[$i + 4][$j + 4])
			&& isset($maps[$i + 5][$j + 5])
		) {
			$cnt = 0;
			if($maps[$i][$j] === '#') $cnt++;
			if($maps[$i + 1][$j + 1] === '#') $cnt++;
			if($maps[$i + 2][$j + 2] === '#') $cnt++;
			if($maps[$i + 3][$j + 3] === '#') $cnt++;
			if($maps[$i + 4][$j + 4] === '#') $cnt++;
			if($maps[$i + 5][$j + 5] === '#') $cnt++;

		}
		if($cnt >= 4) {
			echo 'Yes' . PHP_EOL;
			exit;
		}

		// 斜め上がり
		if(
			isset($maps[$i][$j])
			&& isset($maps[$i - 1][$j + 1])
			&& isset($maps[$i - 2][$j + 2])
			&& isset($maps[$i - 3][$j + 3])
			&& isset($maps[$i - 4][$j + 4])
			&& isset($maps[$i - 5][$j + 5])
		) {
			$cnt = 0;
			if($maps[$i][$j] === '#') $cnt++;
			if($maps[$i - 1][$j + 1] === '#') $cnt++;
			if($maps[$i - 2][$j + 2] === '#') $cnt++;
			if($maps[$i - 3][$j + 3] === '#') $cnt++;
			if($maps[$i - 4][$j + 4] === '#') $cnt++;
			if($maps[$i - 5][$j + 5] === '#') $cnt++;

		}

		if($cnt >= 4) {
			echo 'Yes' . PHP_EOL;
			exit;
		}
	}
}

echo 'No' . PHP_EOL;
