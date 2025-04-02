<?php

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$n = strlen($s);
$diff_smalls = [];
$diff_bigs = [];
$sames = [];
for($i = 0; $i < $n; $i++) {
	if ($s[$i] !== $t[$i]) {
		if($s[$i] < $t[$i]) {
			$diff_bigs[$i] = $t[$i];
		} else {
			$diff_smalls[$i] = $t[$i];
		}
	}
}

ksort($diff_smalls, SORT_NUMERIC);
krsort($diff_bigs, SORT_NUMERIC);

$anss = [];
$s_changed = $s;
foreach ($diff_smalls as $i => $diff_small) {
	$s_changed = substr_replace($s_changed, $diff_small, $i, 1);
	$anss[] = $s_changed;
}

foreach ($diff_bigs as $i => $diff_big) {
	$s_changed = substr_replace($s_changed, $diff_big, $i, 1);
	$anss[] = $s_changed;
}

echo count($anss) . PHP_EOL;
foreach ($anss as $ans) {
	echo $ans . PHP_EOL;
}