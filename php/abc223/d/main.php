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

$queue = new SplPriorityQueue();
foreach ($in_degrees as $node => $in_degree) {
    if($in_degree === 0) {
        $queue->insert($node, -$node);
        $dists[$node] = 0;
    }
}

$sorted_nodes = [];
while($queue->isEmpty() === false) {
    $node = $queue->extract();
    $sorted_nodes[] = $node + 1;

    foreach ($graphs[$node] as $neighbor_node) {
        $in_degrees[$neighbor_node]--;
        // 入次数が0かどうか
        if($in_degrees[$neighbor_node] >= 1) {
            continue;
        }

        $queue->insert($neighbor_node, -$neighbor_node);
    }
}

if(count($sorted_nodes) === $n) {
    echo implode(' ', $sorted_nodes) . PHP_EOL;
    exit;
}
echo -1 . PHP_EOL;
