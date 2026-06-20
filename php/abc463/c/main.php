<?php

[$n] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$hls = [];
$queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    [$h, $l] = fscanf(STDIN, "%d %d");
    $hls[] = [$h, $l];
    $queue->insert([$h, $l], $l);
}

usort($hls, function ($x, $y) {
    return $x[0] <=> $y[0];
});


[$q] = fscanf(STDIN, "%d");
$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
arsort($ts);

//print_r($ts);
$anss = [];
$queue_h = new SplPriorityQueue();
foreach ($ts as $key => $t) {
    while($queue->isEmpty() === false) {
        [$h, $l] = $queue->top();
        if($l > $t) {
            $queue->extract();
            $queue_h->insert($h, $h);
        } else {
            break;
        }
    }
    $anss[$key] = $queue_h->top();
}
//print_r($anss);
ksort($anss);
echo implode(PHP_EOL, array_values($anss)). PHP_EOL;













