<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if(strlen($s) % 2 !== 0) {
	echo 'No' . PHP_EOL;
	exit;
}

$dists = [];
for($i = 0; $i < strlen($s); $i += 2) {
	if($s[$i] !==  $s[$i + 1]) {
		echo 'No' . PHP_EOL;
		exit;
	}
	$dists[$s[$i]] ??= 0;
	$dists[$s[$i]]++;
}

foreach($dists as $key => $value) {
	if($value !== 1) {
		echo 'No' . PHP_EOL;
		exit;
	}
}

echo 'Yes' . PHP_EOL;



