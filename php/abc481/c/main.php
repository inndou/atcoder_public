<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dicts = [];
$queue = new SplQueue();
for($i = 0; $i < $q; $i++) {
    $queue->enqueue($i);
}

for($i = 0; $i < $q; $i++) {
    [$s] = fscanf(STDIN, "%s");

    if(isset($dicts[$s])) {
        echo $dicts[$s] . PHP_EOL;
    } else {
        $value = $queue->dequeue() + 1;
        echo $value . PHP_EOL;
        $dicts[$s] = $value;
    }
}