<?php

 [$n] = fscanf(STDIN, "%d %d");
// [$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 100;
for($i = $n; $i < 10000; $i++) {
    $one = substr($i, 0, 1);
    $two = substr($i, 1, 1);
    $three = substr($i, 2,1);
    if($one * $two == $three) {
        $ans = $i;
        echo $ans . PHP_EOL;
        exit;
    }
}

//for($i = $n; $i <= 1000; $i++){
//	$ns = str_split($i);
//	if($ns[0] * $ns[1] == $ns[2]){
//		echo $i . PHP_EOL;
//		exit;
//	}
//}
