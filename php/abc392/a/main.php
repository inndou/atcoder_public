<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if(
    $as[0] * $as[1] == $as[2]
    || $as[1] * $as[2] == $as[0]
    || $as[2] * $as[0] == $as[1]
) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}