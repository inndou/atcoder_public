<?php

//[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ss = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($ss[0] == '<'){
	if($ss[1] == '<'){
		if($ss[2] == '<'){
			echo 'B' . PHP_EOL;
		} else {
			echo 'C' . PHP_EOL;
		}
	} else {
		echo 'A' . PHP_EOL;
	}
} else {
	if($ss[1] == '<'){
		echo 'A' . PHP_EOL;
	} else {
		if($ss[2] == '<'){
			echo 'C' . PHP_EOL;
		} else {
			echo 'B' . PHP_EOL;
		}
	}
}
