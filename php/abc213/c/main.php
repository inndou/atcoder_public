<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $n] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$abs = [];
$ys = [];
$xs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = explode(' ', $stdin);
	$ys[] = $a;
	$xs[] = $b;
}

asort($ys);
asort($xs);

$count = 0;
$a_before = PHP_INT_MAX;
$y_tmps = [];
foreach($ys as $key => $a) {
	if($a_before != $a) {
		$count++;
	}
	$y_tmps[$key] = $count;
	$a_before = $a;
}

$count = 0;
$b_before = PHP_INT_MAX;
$x_tmps = [];
foreach($xs as $key => $b) {
	if($b_before != $b) {
		$count++;
	}
	$x_tmps[$key] = $count;
	$b_before = $b;
}

for ($i = 0; $i < $n; $i++) {
	$y_tmp = $y_tmps[$i];
	$x_tmp = $x_tmps[$i];
	echo $y_tmp . ' ' . $x_tmp . PHP_EOL;
}


