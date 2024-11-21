<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];


$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	 [$s, $t] = explode(' ', $stdin);
	 $maps[$s] = $t;
}

$visiteds = [];
foreach ($maps as $s => $t) {

	if(isset($visiteds[$s])) {
		continue;
	}

	search($s, $s);
}

echo 'Yes' . PHP_EOL;

function search($s, $start_s) {
	global $maps, $visiteds;

	$visiteds[$s] = true;

	// 再帰完了条件
	if(isset($maps[$s]) === false) {
		return;
	}

	$t = $maps[$s];
	if($t === $start_s) {
		echo 'No' . PHP_EOL;
		exit;
	}

	search($t, $start_s);
}
