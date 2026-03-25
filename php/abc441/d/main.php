<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $l, $s, $t] = fscanf(STDIN, "%d %d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; $i++) {
    [$u, $v, $c] = fscanf(STDIN, "%d %d %d");
    $u--; $v--;
    $graphs[$u][] = [$v, $c];
}

$ans = [];
dfs(0, 0, 0);
$ans = array_unique($ans);
sort($ans);
$ans = array_map(fn($x) => $x + 1, $ans);
echo implode(' ', $ans) . PHP_EOL;


function dfs(int $node, $dist, int $depth) {
    global $graphs, $l, $s, $stop_time, $ans;

    // 再帰完了条件
    if ($depth === $l) {
        if($s <= $dist && $dist <= $stop_time) {
            $ans[] = $node;
        }
        return;
    }

    foreach($graphs[$node] as [$neighbor_node, $neighbor_dist]) {
        dfs($neighbor_node, $dist + $neighbor_dist, $depth + 1);
    }
}



