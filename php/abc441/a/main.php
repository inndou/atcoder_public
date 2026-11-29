<?php

//[$n] = fscanf(STDIN, "%d");
[$p, $q] = fscanf(STDIN, "%d %d");
[$x, $y] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($p <= $x && $x <= $p + 99) {
    if($q <= $y && $y <= $q + 99) {
        echo "Yes" . PHP_EOL;
        exit;
    }
}
echo "No" . PHP_EOL;

