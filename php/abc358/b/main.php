<?php

//[$n] = fscanf(STDIN, "%d %d");
[$n, $a] = fscanf(STDIN, "%d %d");
$ts = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
foreach ($ts as $key => $t) { // 受付開始
	$ans = max($ans, $t) + $a;
	echo $ans . PHP_EOL;
}