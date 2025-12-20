<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
$edges = [];
$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; ++$i) {
    [$from, $to] = fscanf(STDIN, "%d %d");
    $from--; $to--;
    $edges[] = [$from, $to];
    $graphs[$from][] = $to;
}

$in_degrees = array_fill(0, $n, 0);
for($i = 0; $i < $m; ++$i) {
    [$from, $to] = $edges[$i];
    $in_degrees[$to]++;
}

$queue = new SplQueue();
foreach ($in_degrees as $in_degree => $cnt) {
    if($cnt === 0) {
        $queue->enqueue($in_degree);
        $dists[$in_degree] = 0;
    }
}

$sorted_nodes = [];
while($queue->isEmpty() === false) {
    $node = $queue->dequeue();
    $sorted_nodes[] = $node;

    foreach ($graphs[$node] as $neighbor_node) {
        $in_degrees[$neighbor_node]--;
        // 入次数が0かどうか
        if($in_degrees[$neighbor_node] >= 1) {
            continue;
        }

        $queue->enqueue($neighbor_node);
    }
}

print_r($sorted_nodes);

if(count($sorted_nodes) === $n) {
    echo implode(' ', $sorted_nodes) . PHP_EOL;
    exit;
}
echo -1 . PHP_EOL;
