<?php

[$s] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($s >= 200 && $s <= 299) {
    echo 'Success' . PHP_EOL;

} else {
    echo 'Failure' . PHP_EOL;
}