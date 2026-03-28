<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = array_fill(0, $m, 0);
$bs = array_fill(0, $m, 0);
for($i = 0; $i < $n; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $a--; $b--;
    $as[$a] ++;
    $bs[$b] ++;
}

for($i = 0; $i < $m; $i++) {
    echo $bs[$i] - $as[$i] . PHP_EOL;
}


