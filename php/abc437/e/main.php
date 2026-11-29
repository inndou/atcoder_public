<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$n = fscanf(STDIN, "%d");

$children = array_fill(0, $n + 1, []);   // [nodeId][value] = childNodeId
$terminal_arrays = array_fill(0, $n + 1, []); // このノードで終わる arrayId
$array_to_nodes = array_fill(0, $n + 1, -1);    // arrayId → nodeId


$root = 0;
$array_to_nodes[0] = $root;
$next_node_id = 1;

for ($array_id = 1; $array_id <= $n; $array_id++) {
    [$parent_array, $append_value] = fscanf(STDIN, "%d %d");

    $parent_node = $array_to_nodes[$parent_array];

    if (!isset($children[$parent_node][$append_value])) {
        $children[$parent_node][$append_value] = $next_node_id++;
    }

    $current_node = $children[$parent_node][$append_value];
    $array_to_nodes[$array_id] = $current_node;
    $terminal_arrays[$current_node][] = $array_id;
}






//// G[node] = [ y => nextNode ]
//$nodes = array_fill(0, $n + 1, []);
//$word_end_indexes = array_fill(0, $n + 1, []);
//$indexes = array_fill(0, $n + 1, -1);
//
//$indexes[0] = 0;
//$tmp = 1;
//
//for ($child = 1; $child <= $n; $child++) {
//    [$x, $char] = fscanf(STDIN, "%d %d");
//
//    $parent = $indexes[$x];
//    if (!isset($nodes[$parent][$char])) {
//        $nodes[$parent][$char] = $tmp;
//        $tmp++;
//    }
//    $indexes[$child] = $nodes[$parent][$char];
//    $word_end_indexes[$indexes[$child]][] = $child;
//}
//
//$ans = [];

/**
 * 再帰DFS（Python版と同じ構造）
 */
function dfs(int $parent): void {
    global $nodes, $word_end_indexes, $ans;

    // ans += word_end_indexes[i]
    if (!empty($word_end_indexes[$parent])) {
        foreach ($word_end_indexes[$parent] as $index) {
            $ans[] = $index;
        }
    }

    // for j in sorted(nodes[i].keys()):
    if (!empty($nodes[$parent])) {
        $chars = array_keys($nodes[$parent]);
        sort($chars, SORT_NUMERIC);
        foreach ($chars as $char) {
            dfs($nodes[$parent][$char]);
        }
    }
}

dfs(0);

echo implode(' ', $ans) . PHP_EOL;


// TODO 20251221 ダイクストラでtuple(またh配列)比較の場合、distsにある程度配列を保持する必要がある以上、配列のコピーとなり重くなる
//   - TLE以外の解答としてはok
// TODO 20251226 trie木
