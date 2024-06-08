<?php

 [$s] = fscanf(STDIN, "%s");
// [$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$small = 'abcdefghijklmnopqrstuvwxyz';
$large = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
$smalls = str_split($small);
$larges = str_split($large);

$ss = str_split($s);
$small_count = 0;
$large_count = 0;
foreach ($ss as $s_tmp) {
	if(in_array($s_tmp, $smalls)) {
		$small_count++;
	}
	if (in_array($s_tmp, $larges)) {
		$large_count++;
	}
}

$ans = '';
if($large_count > $small_count) {
	$ans = strtoupper($s);
} else {
	$ans = strtolower($s);
}

echo $ans . PHP_EOL;


