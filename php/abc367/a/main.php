<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b, $c] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($b < $c) {
	if($b < $a && $a < $c) {
		echo "No" . PHP_EOL;
	} else {
		echo "Yes" . PHP_EOL;
	}
} else {
	if($b < $a) {
		if ($b < $a && $a < $c + 24) {
			echo "No" . PHP_EOL;
		} else {
			echo "Yes" . PHP_EOL;
		}
	} else {
		if ($b < $a + 24 && $a + 24 < $c + 24) {
			echo "No" . PHP_EOL;
		} else {
			echo "Yes" . PHP_EOL;
		}

	}
}
