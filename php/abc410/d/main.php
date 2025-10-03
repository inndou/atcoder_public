<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$graphs = array_fill(0, $n, []);
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b, $w] = explode(' ', $stdin);
    $a--; $b--;
    $graphs[$a][$b][] = $w; // TODO 複数の重みがある
}

$dists = bellmanFord($graphs, 0, $n);
if($dists[$n - 1] === PHP_INT_MAX) {
    echo -1 . PHP_EOL;
    exit;
}
echo $dists[$n - 1] . PHP_EOL;


// ベルマンフォード法
function bellmanFord($graphs, $start_node, $n) {
    // 初期値
    $distances = array_fill(0, $n, PHP_INT_MAX);

    $distances[$start_node] = 0;

    // 探索
    while (true) {

        // 更新が起こったかどうかを記録する変数
        $update = false;

        // すべての頂点の探索
        for ($node = 0; $node < $n; $node++) {
            // まだ未走査の頂点はスキップする(順番はランダム)
            if ($distances[$node] === PHP_INT_MAX) {
                continue;
            }

            // 隣接する頂点の探索
            foreach ($graphs[$node] as $neighbor_node => $costs) {
                foreach ($costs as $cost) {
                    // コストの比較
                    if ($distances[$neighbor_node] <= ($distances[$node] ^ $cost)) { // TODO
                        continue;
                    }

                    $distances[$neighbor_node] = $distances[$node] ^ $cost;
                    $update = true;
                }
            }
        }

        // 更新が一度も起きなかった場合、終了する
        if ($update === false) {
            break;
        }
    }

    return $distances;
}
