<?php

//[$n] = fscanf(STDIN, "%d");
[$l, $r] = fscanf(STDIN, "%s %s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if($l === '1' && $r === '0') {
	echo 'Yes' . PHP_EOL;
} else if($l === '0' && $r === '1') {
	echo 'No' . PHP_EOL;
} else {
	echo 'Invalid' . PHP_EOL;
}
