<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($s[0] === $s[strlen($s) - 1]) {
    echo "Yes" . PHP_EOL;
} else {
    echo "No" . PHP_EOL;
}

