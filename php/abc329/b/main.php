<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = array_unique($as);
sort($as);

echo $as[count($as) - 2] . PHP_EOL;


//[$n] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//
//$dists = [];
//foreach ($as as $a) {
//	$dists[$a] = true;
//}
//
//$queue = new SplPriorityQueue();
//foreach ($dists as $dist => $value) {
//	$queue->insert($dist, $dist);
//}
//
//$queue->extract();
//echo $queue->top() . PHP_EOL;
//

