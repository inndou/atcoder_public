<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
$graphs = [];
for($i = 0; $i < $n - 1; $i++) {
	[$u, $v] = explode(' ', trim(fgets(STDIN)));
    $u--;
    $v--;
    $graphs[$u][] = $v;
    $graphs[$v][] = $u;
}

$parities = array_fill(0, $n, null);
dfs(0, $graphs, $parities);

$true_count = 0;
$false_count = 0;
foreach ($parities as $parity) {
    if($parity) {
        $true_count++;
    } else {
        $false_count++;
    }
}

$route_count = $true_count * $false_count - $n + 1;

if($route_count % 2 === 0) {
    echo 'Second' . PHP_EOL;
} else {
    echo 'First' . PHP_EOL;
}




function dfs($node, &$graphs, &$parities) {
    foreach($graphs[$node] as $neighbor_node) {
        // 探索済み
        if($parities[$neighbor_node] !== null) {
            continue;
        }

        $parities[$neighbor_node] = !$parities[$node];
        dfs($neighbor_node, $graphs, $parities);
    }
}

















