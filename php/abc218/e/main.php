<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$graphs = [];
$total_cost = 0;
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b, $c] = array_map('intval', explode(' ', $stdin));
    $graphs[$a - 1][$b - 1] = $c;
    $graphs[$b - 1][$a - 1] = $c;
    $total_cost += $c;
}

for($i = 0; $i < $n; $i++) {
    if(isset($graphs[$i]) === false) {
        $graphs[$i] = [];
    }
}

// マイナスのプリム法

$marked = array_fill(0, $n, false);
$mark_count = 0;

// TODO プリムのスタート地点は？
$queue = new SplPriorityQueue();
$queue->insert([$a - 1, 0], 0);

$cost = 0;
while ($mark_count < $n) {
    [$node, $cost_tmp] = $queue->extract();

    if($marked[$node] === true) {
        continue;
    }
    $marked[$node] = true;
    $mark_count++;

    $cost += $cost_tmp;

    foreach ($graphs[$node] as $neighbor_node => $neighbor_node_cost) {
        $queue->insert([$neighbor_node, $neighbor_node_cost], -$neighbor_node_cost); // プラスにする(残り最小/得るのは最大)
    }
}

echo $total_cost - $cost . PHP_EOL;







