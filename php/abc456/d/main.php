<?php

[$t] = fscanf(STDIN, "%t");
for($i = 0; $i < $t; $i++) {
    [$n, $m] = fscanf(STDIN, "%d %d");
    $graphs = array_fill(0, $n, []);
    for ($j = 0; $j < $m; $j++) {
        [$u, $v] = fscanf(STDIN, "%d %d");
        $u--;
        $v--;
        $graphs[$u][] = $v;
        $graphs[$v][] = $u;
    }

    [$w] = fscanf(STDIN, "%d");

    $ss = [];
    $starts = [];
    for ($j = 0; $j < $n; $j++) {
        $s = fscanf(STDIN, "%s");
        $ss[] = $s;
        if($s[0] === 'o') {
            $starts[] = $j;
        }
    }

    foreach ($starts as $start) {
        $result = dfs(0, 0);
        if($result === true) {
            echo 'Yes' . PHP_EOL;
            continue 2;
        }
    }
    echo 'No' . PHP_EOL;
}

function dfs(int $node, int $day) {
    global $graphs, $ss, $w;

    // 再帰完了条件
    if($day > 100) {
        return true;
    }

    // 停止
    if($ss[$node][$day % $w] === 'o') {
        $result = dfs($node, ($day + 1);
        if($result === true) {
            return true;
        }
    }

    foreach ($graphs[$node] as $neighbor_node) {
        if($ss[$neighbor_node][$day % $w] === 'o') {
            $result = dfs($neighbor_node, $day + 1);
            if($result === true) {
                return true;
            }
        }
    }
    return false;
}

