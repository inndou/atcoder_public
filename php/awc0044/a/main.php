<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$water = [];
for($i = 0; $i < $n; $i++) {
    [$c, $s] = fscanf(STDIN, "%d %d");
    $water[$i] = $s;
    if($m > 0) {
        $value = min($m, $c - $s);
        $m -= $value;
        $water[$i] += $value;
    }
}

for($i = 0; $i < $n; $i++) {
    echo $water[$i] . PHP_EOL;
}
