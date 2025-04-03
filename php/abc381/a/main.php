<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ss = explode('/', $s);
if(count($ss) !== 2) {
	echo 'No' . PHP_EOL;
	exit;
}

if($ss[0] === '' && $ss[1] === '') {
	echo 'Yes' . PHP_EOL;
	exit;
}

if(preg_match('/^1+$/', $ss[0]) && preg_match('/^2+$/', $ss[1])) {
	if(strlen($ss[0]) === strlen($ss[1])) {
		echo 'Yes' . PHP_EOL;
		exit;
	}
}

echo 'No' . PHP_EOL;

//if(strlen($s) % 2 !== 0) {
//	$tmp = substr($s, 0, (strlen($s) + 1) / 2);
//	if($tmp === str_repeat('1', (strlen($s) + 1) / 2)) {
//		if($s[(strlen($s) - 1) / 2] === '/') {
//		}
//	}
//}
