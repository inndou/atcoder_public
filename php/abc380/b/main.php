<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$s = trim($s, '|');
$ss = explode('|', $s);
$anss = [];
foreach ($ss as $s_value) {
	$anss[] = strlen($s_value);
}

echo implode(' ', $anss) . PHP_EOL;

