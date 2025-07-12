<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = '';
for($i = 0; $i < $n; $i++) {
    [$c, $l] = fscanf(STDIN, "%s %d");
    for($j = 0; $j < $l; $j++) {
        $ans .= $c;
        if(strlen($ans) > 100) {
            echo 'Too Long' . PHP_EOL;
            exit;
        }
    }
}

echo $ans . PHP_EOL;
