<?php

//[$n] = fscanf(STDIN, "%d");
[$t] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$n, $m, $k] = fscanf(STDIN, "%d %d %d");
    [$s] = fscanf(STDIN, "%s");

    $graphs = array_fill(0, $n, []);
    for($j = 0; $j < $m; $j++) {
        [$u, $v] = fscanf(STDIN, "%d %d");
        $u--; $v--;
        $graphs[$u][] = $v;
        $graphs[$v][] = $u;
    }

    $result = dfs(0, $k);
//    var_dump($result);
    if($result === true) {
        echo 'Alice' . PHP_EOL;
    } else {
        echo 'Bob' . PHP_EOL;
    }
}


function dfs($node, $depth) {
    global $s, $graphs;

    if($depth === 0) {
        if ($s[$node] === 'A') {
            $is_win = true;
        } else {
            $is_win = false;
        }
        return $is_win;
    }

    foreach($graphs[$node] as $neighbor_node) {
        if(dfs($neighbor_node, $depth - 1) === false) {
            return true;
        };
    }
    return false;
}