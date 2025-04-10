<?php

[$a] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if(400 % $a === 0) {
    echo intdiv(400, $a) . PHP_EOL;
} else {
    echo -1 . PHP_EOL;
}
