<?php


[$s] = fscanf(STDIN, "%s");


$n = strlen($s);
$ss = str_split($s);
$maps = [];
for($i = 0; $i < $n; $i++) {
	for($j = $i; $j < $n; $j++) {
		if($i === $j) continue;
		$str = $ss; // TODO 問題
		$str[$i] = $ss[$j];
		$str[$j] = $ss[$i];
		$maps[implode('', $str)] = true;
	}
}

echo count($maps) . PHP_EOL;

