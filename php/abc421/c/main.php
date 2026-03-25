<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$next_a = 0;
$ans1 = 0;
for($i = 0; $i < $n * 2; $i++) {
    if($s[$i] === 'A') {
        $ans1 += abs($i - $next_a);
        $next_a += 2;
    }
}

$next_a = 1;
$ans2 = 0;
for($i = 0; $i < $n * 2; $i++) {
    if($s[$i] === 'A') {
        $ans2 += abs($i - $next_a);
        $next_a += 2;
    }
}
echo min($ans1, $ans2) . PHP_EOL;
