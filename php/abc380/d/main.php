<?php

[$s] = fscanf(STDIN, "%s");
[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ks = explode(' ', trim(fgets(STDIN)));
//$as = [];


$s_length = strlen($s);
$anss = [];
foreach ($ks as $k) {
	$block = intdiv($k - 1, $s_length) + 1;
	$count = substr_count(decbin($block - 1), '1');
	$char_pos = $k % $s_length - 1;
	if($count % 2 === 0) {
		$anss[] = $s[$char_pos];
//		echo 'even' . PHP_EOL;
	} else {
		if(ctype_upper($s[$char_pos]) === true) {
			$anss[] = strtolower($s[$char_pos]);
		} else {
			$anss[] = strtoupper($s[$char_pos]);
		}
//		echo 'odd' . PHP_EOL;
	}
}

echo implode(' ', $anss) . PHP_EOL;


