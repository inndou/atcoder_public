<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; $i ++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $a--; $b--;
    $graphs[$a][] = $b;
}

$visiteds = array_fill(0, $n, false);
$visiteds[0] = true;
dfs(0);
//var_dump($visiteds);
$ans = 0;
for($i = 0; $i < $n; $i ++) {
    if($visiteds[$i] === true) {
        $ans++;
    }
}
echo $ans . PHP_EOL;

function dfs($node) {
    global $graphs, $visiteds;

    foreach($graphs[$node] as $neighbor_node) {
        if($visiteds[$neighbor_node] === true) {
            continue;
        }

        $visiteds[$neighbor_node] = true;
        dfs($neighbor_node);
    }
}
