<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

for($i = 0; $i < $h; $i++) {
	for($j = 0; $j < $h; $j++) {
		if($maps[$i][$j] === '#') {
			if (
				isset($maps[$i - 1][$j]) && $maps[$i - 1][$j] === '#'
				|| isset($maps[$i + 1][$j]) && $maps[$i + 1][$j] === '#'
				|| isset($maps[$i][$j - 1]) && $maps[$i][$j - 1] === '#'
				|| isset($maps[$i][$j + 1]) && $maps[$i][$j + 1] === '#'
			) {
				$hoge = '';
			} else {
				echo 'No' . PHP_EOL;
				exit;
			}
		}
	}
}

echo 'Yes' . PHP_EOL;
