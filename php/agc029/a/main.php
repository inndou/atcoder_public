<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$s = str_replace('W', '0', $s);
$s = str_replace('B', '1', $s);

$ss = str_split($s);

$ans = 0;
for($i = 0; $i < count($ss); $i++){
	if($ss[$i] === '0') {
		$ans += $i;
	}
}

$white_num = substr_count($s, "0");

$ans -= ($white_num - 1) * ($white_num) / 2;




$ans = 0;
for($i = 0; $i < count($ss) - 1; $i++){
	for($j = $i + 1; $j < count($ss); $j++){
		if($ss[$i] > $ss[$j]){
			$ans += $j - $i;
			[$ss[$i], $ss[$j]] = [$ss[$j], $ss[$i]];
		}
	}
}

echo $ans . PHP_EOL;
