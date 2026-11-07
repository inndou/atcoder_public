<?php

[$k] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($as);

if(in_array(9, $as)) {
    echo $as[0] . PHP_EOL;
} else {
    echo -1 . PHP_EOL;
}

