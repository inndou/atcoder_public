<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
$starts = [];
$targets = [];
for ($i = 0; $i < $h; $i++) {
    $as = str_split(trim(fgets(STDIN)));
    for ($j = 0; $j < $w; $j++) {
        if ($as[$j] === 'S') $starts = [$i, $j];
        if ($as[$j] === 'T') $targets = [$i, $j];
    }
    $grids[] = $as;
}

[$n] = fscanf(STDIN, "%d");
$rces = [];
$rc_energies = [];
$is_start_ok = false;
$start_energy = null;;
//$start_node = null;
for ($i = 0; $i < $n; $i++) {
    [$r, $c, $e] = fscanf(STDIN, "%d %d %d");
    $r--; $c--;
    $rces[] = [$r, $c, $e];
    $rc_energies[$r][$c] = $e;

    if ($starts[0] === $r && $starts[1] === $c) {
//        $start_node = $i;
        $is_start_ok = true;
        $start_energy = $e;
    }
}

// startsがあるか
if ($is_start_ok === false) {
    echo 'No' . PHP_EOL;
    exit;
}

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

$queue = new SplPriorityQueue();
$queue->insert([$starts[0], $starts[1], $start_energy], $start_energy);
$energies = array_fill(0, $h, array_fill(0, $w, -1));
$energies[$starts[0]][$starts[1]] = $start_energy;
$visiteds = array_fill(0, $h, array_fill(0, $w, false));

while ($queue->isEmpty() === false) {
    [$y, $x, $energy] = $queue->extract();


    // エネルギー補充
//    if(isset($rc_energies[$y][$x]) === true && $rc_energies[$y][$x] > 0) {
//        $energy = max($energy, $rc_energies[$y][$x]);
//        $rc_energies[$y][$x] = -1; // TODO 一度考慮すればok
//    }
    if ($energy < $energies[$y][$x]) continue;

    // 使用した場合のみ、一度考慮すればok
    if (isset($rc_energies[$y][$x])) {
        $used_energy = max($energy, $rc_energies[$y][$x]);
        if ($used_energy > $energies[$y][$x]) {
            $energies[$y][$x] = $used_energy;
            $energy = $used_energy;
        }
    }

    for ($i = 0; $i < 4; $i++) {
        $neighbor_y = $ys[$i] + $y;
        $neighbor_x = $xs[$i] + $x;

        // 範囲外
        if ($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // 壁
        if ($grids[$neighbor_y][$neighbor_x] === '#') {
            continue;
        }

        // エネルギー比較
        if ($energies[$neighbor_y][$neighbor_x] >= $energy - 1) {
            continue;
        }

        // ゴール
        if ($targets[0] === $neighbor_y && $targets[1] === $neighbor_x) {
            echo 'Yes' . PHP_EOL;
            exit;
        }

        $queue->insert([$neighbor_y, $neighbor_x, $energy - 1], $energy - 1);
        $energies[$neighbor_y][$neighbor_x] = $energy - 1;
    }
}

//// デバッグ用
//foreach($energies as $energy_values) {
//    echo implode(' ', $energy_values) . PHP_EOL;
//}
//echo PHP_EOL;

echo 'No' . PHP_EOL;






//[$n] = fscanf(STDIN, "%d");
//$rces = [];
//$rc_nodes = [];
//$is_start_ok = false;
//$start_node = null;
//for ($i = 0; $i < $n; $i++) {
//    [$r, $c, $e] = fscanf(STDIN, "%d %d %d");
//    $r--; $c--;
//    $rces[] = [$r, $c, $e];
//    $rc_nodes[$r][$c] = $i;
//
//    if ($starts[0] === $r && $starts[1] === $c) {
//        $start_node = $i;
//        $is_start_ok = true;
//    }
//}
//
//// startsがあるか
//if ($is_start_ok === false) {
//    echo 'No' . PHP_EOL;
//    exit;
//}
//
//// graphs
//$ys = [1, 0, -1, 0];
//$xs = [0, 1, 0, -1];
//$graphs = [];
//for ($i = 0; $i < $n; $i++) {
//    [$r, $c, $e] = $rces[$i];
//    $queue = new SplQueue();
//    $queue->enqueue([$r, $c]);
//    $dists = array_fill(0, $h, array_fill(0, $w, -1));
//    $dists[$r][$c] = 0;
//
//    while ($queue->isEmpty() === false) {
//        [$y, $x] = $queue->dequeue();
//        $dist = $dists[$y][$x];
//
//        // 接続
//        if(isset($rc_nodes[$y][$x]) === true) {
//            if($i !== $rc_nodes[$y][$x]) { // 同じノードを除く
//                $graphs[$i][] = $rc_nodes[$y][$x];
//            }
//        }
//
//        for ($j = 0; $j < 4; $j++) {
//            $neighbor_y = $ys[$j] + $y;
//            $neighbor_x = $xs[$j] + $x;
//
//            // 範囲外
//            if ($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
//                continue;
//            }
//
//            // 壁
//            if ($grids[$neighbor_y][$neighbor_x] === '#') {
//                continue;
//            }
//
//            // 探索済み
//            if ($dists[$neighbor_y][$neighbor_x] !== -1) {
//                continue;
//            }
//
//            // エネルギー
//            if($dist + 1 > $e) continue;
//
//            // ゴール
//            if ($targets[0] === $neighbor_y && $targets[1] === $neighbor_x) {
//                $graphs[$i][] = $n;
//                // 一旦飛ばしてok
//                break 2;
//            }
//
//            // 未探索
//            $queue->enqueue([$neighbor_y, $neighbor_x]);
//            $dists[$neighbor_y][$neighbor_x] = $dist + 1;
//        }
//    }
//}
//
//
////var_dump($graphs);
//
//$visiteds = array_fill(0, $n + 1, false);
//dfs($start_node);
//echo 'No' . PHP_EOL;
//
///**
// * @throws Exception
// */
//function dfs(int $node): void {
//    global $graphs, $visiteds, $n;
//
//    // 再帰完了条件
//    if($node === $n) { // ゴール
//        echo 'Yes' . PHP_EOL;
//        exit;
//    }
//
//    if(isset($graphs[$node]) === false) {
//        return;
//    }
//
//    foreach ($graphs[$node] as $neighbor_node) {
//        // 探索済み
//        if($visiteds[$neighbor_node] === true) {
//            continue;
//        }
//
//        $visiteds[$neighbor_node] = true;
//        dfs($neighbor_node);
//    }
//}
//


// TODO 20250930 通常想定解であるのBFS/dfsの組合せの場合、ベストの調整をしても1つTLEとなる
// TODO エネルギーでmax()で補充して、ダイクストラ類似($visiteds は必要ない)
// TODO エネルギーは一度考慮すればok(エネルギー削除)(max判定していたので) → エネルギーは使用した際に考慮すればok(エネルギー削除)(max判定していたので) に変更
// (問題文に忠実にすれば→後半であるが、なぜ→前がxなのかは、消すことによって$queueに入っている状態に影響を及ぼすため)











