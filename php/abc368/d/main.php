<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");


$graphs = [];
for($i = 0; $i < $n - 1; $i++) {
    [$a, $b] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $a--; $b--;
    $graphs[$a][] = $b;
    $graphs[$b][] = $a;
}

$vs = array_map('intval', explode(' ', trim(fgets(STDIN))));
$vs = array_map(fn($v) => $v - 1, $vs);
$v_some = array_flip($vs);

$visiteds = array_fill(0, $n, false);
$visiteds[$vs[0]] = true;
$node_bools[$vs[0]] = true;
$node_bools = [];
dfs($vs[0]);

$node_bools = array_filter($node_bools, fn($v) => $v === true);
echo count($node_bools) . PHP_EOL;

function dfs($node) {
    global $graphs, $v_some, $visiteds, $node_bools;

    // 再帰完了条件
    $result = false;
    foreach($graphs[$node] as $neighbor_node) {
        // 探索済み
        if($visiteds[$neighbor_node] === true) {
            continue;
        }
        $visiteds[$neighbor_node] = true;

        $result_tmp = dfs($neighbor_node);
        if($result_tmp === true) { // 帰りがけにチェック
            $result = true;
        }
    }

    if(isset($v_some[$node]) === true) { // vにあり
        $result = true;
    }

    $node_bools[$node] = $result;

    return $result;
}























////$as = explode(' ', trim(fgets(STDIN)));
//$bas = [];
//for ($i = 0; $i < $n - 1; $i++) {
//	$stdin = trim(fgets(STDIN));
//	[$a, $b] = array_map('intval', explode(' ', $stdin));
//	$bas[$b] = $a;
//}
//
//$vs = explode(' ', trim(fgets(STDIN)));
//
//$maps = [];
//function recurse($cur) {
//	global $bas, $dps;
//	if(isset($bas[$cur]) === false) {
//		return;
//	}
//
//	$dps[$bas[$cur]] = true;
//	recurse($bas[$cur]);
//}
//
//foreach ($vs as $v) {
//	$maps[$v] = true;
//	recurse($v);
//}
//
//echo count($maps) . PHP_EOL;
//
//
