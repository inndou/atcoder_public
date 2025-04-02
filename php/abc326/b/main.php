<?php

 [$n] = fscanf(STDIN, "%d %d");
// [$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



for($i = $n; $i <= 1000; $i++){
	$ns = str_split($i);
	if($ns[0] * $ns[1] == $ns[2]){
		echo $i . PHP_EOL;
		exit;
	}
}
