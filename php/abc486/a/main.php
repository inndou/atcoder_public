<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = [];
for($i = 0; $i < $n; $i++) {
    if($s[$i] === 'A') {
        $ans[] = 'Alpha';
    } else if($s[$i] === 'B') {
        $ans[] = 'Bravo';
    } else if($s[$i] === 'C') {
        $ans[] = 'Charlie';
    }
}

echo implode(' ', $ans) . PHP_EOL;





