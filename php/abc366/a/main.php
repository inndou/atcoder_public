<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t, $a] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($t > intdiv($n, 2)) {
	echo 'Yes' . PHP_EOL;
} else if($a > intdiv($n, 2)) {
	echo 'Yes' . PHP_EOL;
} else {
	echo 'No' . PHP_EOL;
}
