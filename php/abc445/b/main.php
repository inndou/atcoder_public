<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$max = 0;
$ss = [];
for($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $max = max($max, strlen($s));
    $ss[] = $s;
}

foreach ($ss as $s) {
    $len = intdiv($max - strlen($s), 2);
    $ans = str_pad($s, strlen($s) + $len, ".", STR_PAD_LEFT);
    echo str_pad($ans, $max, ".", STR_PAD_RIGHT) . PHP_EOL;
}

