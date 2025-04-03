<?php

//[$n] = fscanf(STDIN, "%d %d");
[$n, $m] = fscanf(STDIN, "%s %s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($n == 'AtCoder' && $m == 'Land') {
	echo 'Yes' . PHP_EOL;
} else {
	echo 'No' . PHP_EOL;
}
