<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $h, $k] = fscanf(STDIN, "%d %d %d %d");
[$s] = fscanf(STDIN, "%s");

//$as = explode(' ', trim(fgets(STDIN)));
$xys = [];
while ($stdin = trim(fgets(STDIN))) {
	[$x, $y] = array_map('intval', explode(' ', $stdin));
	$xys[$x][$y] = true;
}

$pos = [0, 0];
for($i = 0; $i < strlen($s); $i++){
	// 移動
	if($s[$i] === 'R') {
		$pos[0]++;
	} else if($s[$i] === 'L') {
		$pos[0]--;
	} else if($s[$i] === 'U') {
		$pos[1]++;
	} else if($s[$i] === 'D') {
		$pos[1]--;
	}

	$h--;

	if($h < 0) {
		echo 'No' . PHP_EOL;
		exit;
	}

	// 薬があるか
	if(isset($xys[$pos[0]][$pos[1]]) === true && $xys[$pos[0]][$pos[1]] === true) {
		if($h < $k) {
			$xys[$pos[0]][$pos[1]] = false;
			$h = $k;
		}
	}
}

echo 'Yes' . PHP_EOL;
