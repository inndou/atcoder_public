<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = str_split($s);
$ss = array_flip($ss);


// バブルソート



$sample = 'atcoder';
$array = [];
for($i = 0; $i < count($ss); $i++) {
	$pos = $ss[$sample[$i]];

	$array[$pos] = $i;
}

ksort($array);

$ans = 0;
for($i = 0; $i < count($array) - 1; $i++) {
	for($j = $i + 1; $j < count($array); $j++) {
		if($array[$i] > $array[$j]) {
			[$array[$i], $array[$j]] = [$array[$j], $array[$i]];
			$ans++;
		}
	}
}

echo $ans . PHP_EOL;



