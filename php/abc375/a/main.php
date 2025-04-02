<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = 0;
for($i = 0; $i < $n - 2; $i++){
	if($s[$i] === '#' && $s[$i + 1] === '.' && $s[$i + 2] === '#'){
		$ans++;
	}
}

echo $ans . PHP_EOL;