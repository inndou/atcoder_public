<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


if(
    ($a + $b) === 9
    ||($a - $b) === 9
    ||($a * $b) === 9
    ||($a / $b) === 9
) {
    echo 'Nine' . PHP_EOL;
} else {
    echo 'Nein' . PHP_EOL;
}

