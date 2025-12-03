<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; $i++) {
    [$u, $v] = fscanf(STDIN, "%d %d");
    $u--; $v--;
    $graphs[$u][] = $v;
    $graphs[$v][] = $u;
}

$delete_num_total = PHP_INT_MAX;
for($i = 0; $i < 1 << $n; $i++) {
    $parities = array_fill(0, $n, false);
    $bin = decbin($i);
    for($j = 0; $j < strlen($bin); $j++) {
        if(($i >> $j)  & 1 === 1) {
//        if($i & (1 << $j) > 1) {
//        if($bin[strlen($bin) - $j - 1] == '1') {
            $parities[$j] = true;
        }
    }
//    var_dump($parities);

    $deleteds = [];
    $visiteds = array_fill(0, $n, false);
    $delete_num = 0;
    for($j = 0; $j < $n; $j++) { // 連結なしの場合のため、全ノード開始
        dfs($j);
    }

    for($j = 0; $j < $n; $j++) {
        if($visiteds[$j] === false) continue 2;
    }

    if($delete_num < $delete_num_total) {
        $delete_num_total = $delete_num;
    }
}

echo $delete_num_total . PHP_EOL;

function dfs($node) {
    global $delete_num, $parities, $graphs, $visiteds, $deleteds;

    if($visiteds[$node] === true) {
        return;
    }
    $visiteds[$node] = true;

    // 再帰完了条件
    foreach($graphs[$node] as $neighbor_node) {
        // 同じ
        if($parities[$neighbor_node] === $parities[$node]) {
            if(
                isset($deleteds[$node][$neighbor_node]) === false
                && isset($deleteds["{$neighbor_node}:{$node}"]) === false
            ) {
                $deleteds["{$node}:{$neighbor_node}"] = true;
                $deleteds["{$neighbor_node}:{$node}"] = true;
                $delete_num++;
            }
            continue;
        }

        dfs($neighbor_node);
    }
}

