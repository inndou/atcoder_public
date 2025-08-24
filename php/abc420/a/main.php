<?php

//[$n] = fscanf(STDIN, "%d");
[$x, $y] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if(($x + $y) % 12 === 0) {
    echo 12 . PHP_EOL;
} else {
    echo ($x + $y) % 12 . PHP_EOL;
}



