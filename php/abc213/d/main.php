<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = array_map('intval', explode(' ', $stdin));
    $maps[$a - 1][] = $b - 1;
    $maps[$b - 1][] = $a - 1;
}

 foreach ($maps as $key => $map_values) {
     sort($map_values);
     $maps[$key] = $map_values;
 }


// dfs
$traces = [];
$visiteds = array_fill(0, $n, false);
$visiteds[0] = true;

search(0);

function search($node) {
    global $n, $maps, $visiteds, $traces;

    $traces[] = $node + 1;

    // 再帰完了条件
    if($node === $n && count($traces) !== 1) {
        return;
    }

    $is_visited = false;
    foreach($maps[$node] as $neighbor_node) {
        // 探索済み
        if($visiteds[$neighbor_node] === true) {
            continue;
        }

        if($is_visited === true) {
            $traces[] = $node + 1;
        }

        $visiteds[$neighbor_node] = true;
        $is_visited = true;
        search($neighbor_node);
    }

    if($is_visited === true) {
        $traces[] = $node + 1;
    }
}

echo implode(' ', $traces) . PHP_EOL;
