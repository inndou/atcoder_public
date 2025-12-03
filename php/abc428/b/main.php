<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i <= $n - $k; $i++) {
    $word = substr($s, $i, $k);
    $dists[$word] ??= 0;
    $dists[$word]++;
}

$max = max($dists);
$anss = [];
foreach($dists as $word => $count) {
    if($count === $max) {
        $anss[] = $word;
    }
}

sort($anss);
echo $max . PHP_EOL;
echo implode(' ', $anss) . PHP_EOL;
