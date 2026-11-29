<?php

[$t] = fscanf(STDIN, "%d");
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
        [$s] = fscanf(STDIN, "%s");
        $ss[] = $s;
        if($s[0] === 'o') {
            $starts[] = $j;
        }
    }

    foreach ($starts as $start) {
        $result = dfs($start, 0, $start);
        if($result === true) {
            echo 'Yes' . PHP_EOL;
            continue 2;
        }
    }
    echo 'No' . PHP_EOL;
}

function dfs(int $node, int $day, int $start) {
    global $graphs, $ss, $w, $n;

    // 再帰完了条件
    if($day !== 0 && $day % $w === 0 && $node === $start) {
        return true;
    }
    if($day > $n * $w) {
        return true;
    }

    // 停止
    if($ss[$node][$day % $w] === 'o') {
        $result = dfs($node, $day + 1, $start);
        if($result === true) {
            return true;
        }
    }

    foreach ($graphs[$node] as $neighbor_node) {
        if($ss[$neighbor_node][$day % $w] === 'o') {
            $result = dfs($neighbor_node, $day + 1, $start);
            if($result === true) {
                return true;
            }
        }
    }
    return false;
}

