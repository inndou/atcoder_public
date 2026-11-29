<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $k, $m] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$xys = [];
for($i = 0; $i < $n; $i++) {
    [$x, $y] = fscanf(STDIN, "%d %d");
    $xys[] = [$x, $y];
}

usort($xys, function ($a, $b) {
    return $a[0] <=> $b[0];
});

$y_queue = new SplPriorityQueue();
$ans = 0;
for($i = 0; $i < $n; $i++) {
    [$x, $y] = $xys[$i];

    if($y_queue->isEmpty() === true) {
        $ans++;
    } else {
        if($y_queue->top() > $y) {
            $ans++;
        }
    }

    $y_queue->insert($y, -$y);
}
echo $ans . PHP_EOL;


















