<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $t; $i++) {
    [$n, $m, $x, $y] = fscanf(STDIN, "%d %d %d %d");
    $x--; $y--;
    $graphs = [];
    for($j = 0; $j < $m; $j++) {
        [$u, $v] = fscanf(STDIN, "%d %d");
        $u--; $v--;
        $graphs[$u][$v] = true;
        $graphs[$v][$u] = true;
    }

    for($j = 0; $j < $n; $j++) {
        ksort($graphs[$j]);
    }

    $goal_node = $y;
    $visited = array_fill(0, $n, false);
    $routes = [$x + 1];
    dfs($x, $routes);
}


function dfs(int $node, array $routes) {
    global $visited, $graphs, $goal_node;

    // 再帰完了条件
    if($visited[$node] === true) {
        return;
    }
    $visited[$node] = true;

    if($node === $goal_node) {
        echo implode(" ", $routes) . PHP_EOL;
        return;
    }


    foreach($graphs[$node] as $node_neighbor => $boolean) {
        $routes[] = $node_neighbor + 1;
        dfs($node_neighbor, $routes);
        array_pop($routes);
    }
}

