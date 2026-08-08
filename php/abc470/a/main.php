<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 1; $i <= $n; $i ++) {
    if ($i % 3 === 0) {
        echo 'Fizz' . PHP_EOL;
    } else {
        echo $i . PHP_EOL;
    }
}

