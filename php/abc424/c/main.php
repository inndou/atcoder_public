<?php

[$n] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = [];
$starts = [];
for($i = 0; $i < $n; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $a--; $b--;
    if($a === -1 && $b === -1) {
        $starts[] = $i;
    }
    $graphs[$a][] = $i;
    $graphs[$b][] = $i;
}


// start 複数あり
$visiteds = array_fill(0, $n, false);
foreach($starts as $start) {
    $visiteds[$start] = true;
    dfs($start);
}

$ans = 0;
foreach($visiteds as $visited) {
    if($visited === true) {
        $ans++;
    }
}
echo $ans . PHP_EOL;

function dfs(int $node) {
    global $graphs, $visiteds;

    if(isset($graphs[$node]) === false) {
        return;
    }
    foreach($graphs[$node] as $neighbor_node) {
        // 探索済み
        if ($visiteds[$neighbor_node] === true) {
            continue;
        }

        $visiteds[$neighbor_node] = true;
        dfs($neighbor_node);
    }
}
