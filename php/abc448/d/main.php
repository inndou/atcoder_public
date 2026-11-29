<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$graphs = array_fill(0, $n, []);
for($i = 0; $i < $n - 1; $i++) {
    [$u, $v] = fscanf(STDIN, "%d %d");
    $u--; $v--;
    $graphs[$u][] = $v;
    $graphs[$v][] = $u;
}

$visiteds = array_fill(0, $n, false);
$visiteds[0] = true;
$anss = array_fill(0, $n, '');
$routes = [$as[0] => 1];
dfs(0, $routes,1);
echo implode(PHP_EOL, $anss) . PHP_EOL;

function dfs(int $node, array &$routes, int $depth) {
    global $graphs, $visiteds, $as, $anss;

    if($depth === count($routes)) {
        $anss[$node] = 'No';
    } else {
        $anss[$node] = 'Yes';
    }

    foreach($graphs[$node] as $neighbor_node) {
        $a = $as[$neighbor_node];
        // 探索済み
        if($visiteds[$neighbor_node] === true) {
            continue;
        }
        $visiteds[$neighbor_node] = true;

        $routes[$a] ??= 0;
        $routes[$a]++;
        dfs($neighbor_node, $routes, $depth + 1);
        $routes[$a]--;
        if($routes[$a] === 0) {
            unset($routes[$a]);
        }
    }
}











