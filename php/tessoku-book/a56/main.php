<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b, $c, $d] = explode(' ', $stdin);

    $ab = substr($s, $a - 1, $b - $a + 1);
    $cd = substr($s, $c - 1, $d - $c + 1);
    if($ab === $cd) {
        echo "Yes" . PHP_EOL;
    } else {
        echo "No" . PHP_EOL;
    }
}

