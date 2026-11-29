<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
$starts = [];
for($y = 0; $y < $n; $y++) {
    $stdin = trim(fgets(STDIN));
  	$grids[] = $stdin;
    for($x = 0; $x < $n; $x++) {
        if($stdin[$x] == 'P') {
            $starts[] = [$y, $x]; // P1, P2は区別なしでok
        }
    }
}



$queue = new SplQueue();
$dists = array_fill(0, $n * $n, array_fill(0, $n * $n, -1));
$node0 = packNode($starts[0][0], $starts[0][1], $n);
$node1 = packNode($starts[1][0], $starts[1][1], $n);
if($node0 > $node1) [$node0, $node1] = [$node1, $node0]; // replace
//$cross_node = packNode($node0, $node1, $n * $n);
$dists[$node0][$node1] = 0;
$queue->enqueue([$node0, $node1]);

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

while($queue->isEmpty() === false) {
//    $cross_node = $queue->dequeue();
//    [$node0, $node1] = unpackNode($cross_node, $n * $n);
    [$node0, $node1] = $queue->dequeue();
    if($node0 > $node1) [$node0, $node1] = [$node1, $node0]; // replace
    [$y0, $x0] = unpackNode($node0, $n);
    [$y1, $x1] = unpackNode($node1, $n);
    $dist = $dists[$node0][$node1];

    if($y0 === $y1 && $x0 === $x1) {
        echo $dist . PHP_EOL;
        exit;
    }

    for ($dir = 0; $dir < 4; $dir++) {
        $neighbor_y0 = $y0 + $ys[$dir];
        $neighbor_x0 = $x0 + $xs[$dir];
        $neighbor_y1 = $y1 + $ys[$dir];
        $neighbor_x1 = $x1 + $xs[$dir];

        // 範囲外
        if($neighbor_y0 < 0 || $n <= $neighbor_y0) {
            $neighbor_y0 = $y0;
        }
        if($neighbor_x0 < 0 || $n <= $neighbor_x0) {
            $neighbor_x0 = $x0;
        }
        if($neighbor_y1 < 0 || $n <= $neighbor_y1) {
            $neighbor_y1 = $y1;
        }
        if($neighbor_x1 < 0 || $n <= $neighbor_x1) {
            $neighbor_x1 = $x1;
        }

        // 壁
        if($grids[$neighbor_y0][$neighbor_x0] === '#') {
            $neighbor_y0 = $y0;
            $neighbor_x0 = $x0;
        }
        if($grids[$neighbor_y1][$neighbor_x1] === '#') {
            $neighbor_y1 = $y1;
            $neighbor_x1 = $x1;
        }

        $neighbor_node0 = packNode($neighbor_y0, $neighbor_x0, $n);
        $neighbor_node1 = packNode($neighbor_y1, $neighbor_x1, $n);
        if($neighbor_node0 > $neighbor_node1) [$neighbor_node0, $neighbor_node1] = [$neighbor_node1, $neighbor_node0]; // replace

        // 探索済み
        if($dists[$neighbor_node0][$neighbor_node1] !== -1) {
            continue;
        }

        $dists[$neighbor_node0][$neighbor_node1] = $dist + 1;
        $queue->enqueue([$neighbor_node0, $neighbor_node1]);
    }
}

echo -1 . PHP_EOL;



function packNode($y, $x, $w): int {
    return $y * $w + $x;
}

function unpackNode($node, $w): array {
    return [intdiv($node, $w), $node % $w];
}



//$maps = [];
//$players = [];
//for ($dir = 0; $dir < $n; $dir++) {
//    [$s] = fscanf(STDIN, "%s");
//    $ss = str_split($s);
//    $maps[] = $ss;
//    for($j = 0; $j < $n; $j++) {
//        if($ss[$j] == 'P') {
//            $players[] = [$dir, $j];
//        }
//    }
//}
//
//$ys = [1, 0, -1, 0];
//$xs = [0, 1, 0, -1];
//$h = $n;
//$w = $n;
//
//$queue_player0 = new SplQueue();
//$queue_player0->enqueue($players[0]);
//$queue_player1 = new SplQueue();
//$queue_player1->enqueue($players[1]);
//$queue_dist = new SplQueue();
//$queue_dist->enqueue(0);
//$visiteds = [];
//$visiteds[packNode($n, $players[0][0], $players[0][1]) * $n * $n + packNode($n, $players[1][0], $players[1][1])] = true;
//
//while ($queue_player0->isEmpty() === false) {
//    [$y0, $x0] = $queue_player0->dequeue();
//    [$y1, $x1] = $queue_player1->dequeue();
//    $dist = $queue_dist->dequeue();
//
//    for($dir = 0; $dir < 4; $dir++) {
//        $neighbor_y0 = $y0 + $ys[$dir];
//        $neighbor_x0 = $x0 + $xs[$dir];
//        $neighbor_y1 = $y1 + $ys[$dir];
//        $neighbor_x1 = $x1 + $xs[$dir];
//
//        // 移動
//        [$y0_cur, $x0_cur] = move($y0, $x0, $neighbor_y0, $neighbor_x0);
//        [$y1_cur, $x1_cur] = move($y1, $x1, $neighbor_y1, $neighbor_x1);
//
//        // 出会う
//        if($y0_cur === $y1_cur && $x0_cur === $x1_cur) {
//            echo $dist + 1 . PHP_EOL;
//            exit;
//        }
//
//        // 探索済み
//        $neighbor_node = packNode($n, $y0_cur, $x0_cur) * $n * $n + packNode($n, $y1_cur, $x1_cur);
//        if(
//            isset($visiteds[$neighbor_node]) === true
//            && $visiteds[$neighbor_node] === true
//        ) {
//            continue;
//        }
//        $visiteds[$neighbor_node] = true;
//
//        $queue_player0->enqueue([$y0_cur, $x0_cur]);
//        $queue_player1->enqueue([$y1_cur, $x1_cur]);
//        $queue_dist->enqueue($dist + 1);
//    }
//}
//
//echo '-1' . PHP_EOL;
//
//
//function move(int $y_pre, int $x_pre, int $y_cur, int $x_cur): array {
//    global $h, $w, $maps;
//
//    // 範囲外(とどまる)
//    if($y_cur >= $h || $y_cur < 0 || $x_cur >= $w || $x_cur < 0) {
//        return [$y_pre, $x_pre];
//    }
//
//    // 壁(とどまる)
//    if($maps[$y_cur][$x_cur] === "#") {
//        return [$y_pre, $x_pre];
//    }
//
//    return [$y_cur, $x_cur];
//}
//
//function packNode(int $w, int $y, int $x): int {
//    return $y * $w + $x;
//}
//
//function unpackNode(int $w, int $node): array {
//    $y = intdiv($node, $w);
//    $x = $node % $w;
//    return [$y, $x];
//}




















//$links = array_fill(0, $n ** 2, array_fill(0, $n ** 2, []));
//for($player0_node = 0; $player0_node < $n * $n; $player0_node++) {
//    for($player1_node = 0; $player1_node < $n * $n; $player1_node++) {
//
//        [$player0_y, $player0_x] = unpackNode($n, $player0_node);
//        [$player1_y, $player1_x] = unpackNode($n, $player1_node);
//
//        // 障害物
//        if($maps[$player0_y][$player0_x] === '#') {
//            continue;
//        }
//        if($maps[$player1_y][$player1_x] === '#') {
//            continue;
//        }
//
//        for($dir = 0; $dir < 4; $dir++) {
//            $neighbor_player0_y = $player0_y + $ys[$dir];
//            $neighbor_player0_x = $player0_x + $xs[$dir];
//            $neighbor_player1_y = $player1_y + $ys[$dir];
//            $neighbor_player1_x = $player1_x + $xs[$dir];
//
//            // 範囲外
//            if($neighbor_player0_x >= $n || $neighbor_player0_x < 0 || $neighbor_player0_y >= $n || $neighbor_player0_y < 0) {
//                continue;
//            }
//            if($neighbor_player1_x >= $n || $neighbor_player1_x < 0 || $neighbor_player1_y >= $n || $neighbor_player1_y < 0) {
//                continue;
//            }
//
//            // 障害物
//            if($maps[$neighbor_player0_y][$neighbor_player0_x] === '#') {
//                if($dir === 0) $neighbor_player0_y--;
//                if($dir === 1) $neighbor_player0_x--;
//                if($dir === 2) $neighbor_player0_y++;
//                if($dir === 3) $neighbor_player0_x++;
//            }
//            if($maps[$neighbor_player1_y][$neighbor_player1_x] === '#') {
//                if($dir === 0) $neighbor_player1_y--;
//                if($dir === 1) $neighbor_player1_x--;
//                if($dir === 2) $neighbor_player1_y++;
//                if($dir === 3) $neighbor_player1_x++;
//            }
//
//            $neighbor_player0_node = packNode($n, $neighbor_player0_y, $neighbor_player0_x);
//            $neighbor_player1_node = packNode($n, $neighbor_player1_y, $neighbor_player1_x);
//            $links[$player0_node][$player1_node][$neighbor_player0_node] = $neighbor_player1_node;
//        }
//    }
//}
//
//
//
//
//
//
//function packNode(int $w, int $y, int $x): int {
//    return $y * $w + $x;
//}
//
//function unpackNode(int $w, int $node): array {
//    $y = intdiv($node, $w);
//    $x = $node % $w;
//    return [$y, $x];
//}



//$ys = [1, 0, -1, 0];
//$xs = [0, 1, 0, -1];
//
//$queue = new SplPriorityQueue();
//$queue->insert([$players[0][0], $players[0][1], 0], 0);
//$queue->insert([$players[1][0], $players[1][1], 1], 0);
//$dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));
//$dists[$players[0][0]][$players[0][1]] = 0;
//$dists[$players[1][0]][$players[1][1]] = 0;
//$visiteds = array_fill(0, $n, array_fill(0, $n, [false, false]));
////$visiteds = array_fill(0, $n, array_fill(0, $n, false));
////$visiteds[$players[0][0]][$players[0][1]] = true;
////$visiteds[$players[1][0]][$players[1][1]] = true;
////$player_nums = array_fill(0, $n, array_fill(0, $n, 0));
////$player_nums[$players[0][0]][$players[0][1]] = 0;
////$player_nums[$players[1][0]][$players[1][1]] = 0;
//
//while ($queue->isEmpty() === false) {
//    [$y, $x, $player_id] = $queue->extract();
//    $dist = $dists[$y][$x];
//    $other_player_id = $player_id === 0 ? 0 : 1;
//
////    // ここで判定
////    $player_nums[$y][$x]++; // TODO お互いの道がごっちゃなる // TODO 2頂点ダイクストラ
////    if($player_nums[$y][$x] === 2) {
////        echo $dist . PHP_EOL;
////        exit;
////    }
//
//    // 探索済み
//    if($visiteds[$y][$x][$player_id] === true) {
//        continue;
//    }
//    $visiteds[$y][$x][$player_id] = true;
//
//    for($i = 0; $i < 4; $i++) {
//        $neighbor_y = $y + $ys[$i];
//        $neighbor_x = $x + $xs[$i];
//
//        // 範囲外
//        if($neighbor_y >= $n || $neighbor_y < 0 || $neighbor_x >= $n || $neighbor_x < 0) {
//            continue;
//        }
//
//        // 壁
//        if($maps[$neighbor_y][$neighbor_x] === '#') {
//            continue;
//        }
//
//        // 他のプレイヤーが通過
//        if($visiteds[$y][$x][$other_player_id] === true) {
//            echo $dist + 1 . PHP_EOL;
//            exit;
//        }
//
//        // 距離
//        $neighbor_dist = $dists[$neighbor_y][$neighbor_x];
//        if($neighbor_dist < $dist + 1) {
//            continue;
//        }
//
//        $queue->insert([$neighbor_y, $neighbor_x], -($dist + 1));
//        $dists[$neighbor_y][$neighbor_x] = $dist + 1;
//    }
//}
//
//echo -1 . PHP_EOL;




// TODO 20260915 問題設定を完全に読み間違い - 考察の練り直し
// TODO BFSをやりながら、移動する
// TODO visited(配列 初期は[]でok packNodeでキーを作成 値はtrue)・$queue0, $queue1, $queue_dist, move関数の作成・























