<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = array_fill(0, $n, []);
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b, $x, $y] = array_map('intval', explode(' ', $stdin));
    $a--; $b--;
    $graphs[$a][$b] = [$x, $y];
    $graphs[$b][$a] = [-$x, -$y];
}

$node_poss = array_fill(0, $n, []);
$node_poss[0] = [0, 0];
$node_is_duplicates = array_fill(0, $n, false);
dfs(0);

for($i = 0; $i < $n; $i++) {
    if(count($node_poss[$i]) === 0) {
        echo 'undecidable' . PHP_EOL;
        continue;
    }
    if($node_is_duplicates[$i] === true) {
        echo 'undecidable' . PHP_EOL;
        continue;
    }
    echo implode(' ', $node_poss[$i]) . PHP_EOL;
}


function dfs(int $node): bool {
    global $graphs, $node_poss, $node_is_duplicates;
    [$x, $y] = $node_poss[$node];

    foreach($graphs[$node] as $neighbor_node => [$additional_x, $additional_y]) {
        $neighbor_x = $x + $additional_x;
        $neighbor_y = $y + $additional_y;

        // 探索済み
        if(count($node_poss[$neighbor_node]) > 0) {
            if(
                $neighbor_x !== $node_poss[$neighbor_node][0]
                || $neighbor_y !== $node_poss[$neighbor_node][1]
            ) {
                $node_is_duplicates[$neighbor_node] = true;
            }

            continue;
        }

        $node_poss[$neighbor_node] = [$neighbor_x, $neighbor_y];
        $result = dfs($neighbor_node);
        if($result === false) {
            return false;
        }
    }

    return true;
}


// TODO 20250823 ok 実装まである程度時間かかり
// TODO 20250823 x(python) 重み付きunion_findの場合、重みを変更するのみでok
