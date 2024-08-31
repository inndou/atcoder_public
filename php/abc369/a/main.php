<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if($b === $a) {
	echo '1' . PHP_EOL;
} else if(($b - $a) % 2 === 0) {
	echo '3' . PHP_EOL;
} else {
	echo '2' . PHP_EOL;
}

