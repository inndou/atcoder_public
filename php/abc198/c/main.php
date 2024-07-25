<?php

//[$n] = fscanf(STDIN, "%d");
[$r, $x, $y] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$euc = sqrt($x * $x + $y * $y);
$ans = intdiv($euc, $r);
if(fmod($euc, $r) == 0){
	//
} else {
	$ans = $ans + 1;
	if($ans === 1) {
		$ans = 2; // 最低2以上
	}
}

echo $ans . PHP_EOL;

