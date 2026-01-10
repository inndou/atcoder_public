<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
const _CARD_NUM = 200;

$grids = [];
for($y = 0; $y < $n; $y++) {
    $stdin = trim(fgets(STDIN));
	$lines = array_map('intval', explode(' ', $stdin));
    $grids []= $lines;
}
$starts = []; // 0 の斜め走査 // TODO あっていない
for ($s = 0; $s <= 2 * ($n - 1); $s++) {// s = x + y
    for ($y = $n - 1; $y >= 0; $y--) {// 下 → 上
        $x = $s - $y;
        if (0 <= $x && $x < $n) {
            if($grids[$y][$x] === 0) {
                $starts = [$y, $x];
            }
        }
    }
}

print_r($starts);

// TODO 幅優先探索(ダイクストラ)
// TODO 移動上のものは一旦拾う
// TODO カード(持っていない場合、距離少ない)がある道を選ぶ 距離で操作

$start_card = $grids[$starts[0]][$starts[1]];



while(true) {
    [$nexts, $next_card, $dist] = placeBfs($starts, $start_card);
    if($nexts === null) {
        break;
    }
    $starts = $nexts;
    $start_card = $next_card;
    echo $next_card . PHP_EOL;
}
// TODO 一番遠いところを狙う
function placeBfs(array $starts, int $start_card) {
    global $n, $grids;
    $queue = new SplPriorityQueue();
    $queue->insert([$starts[0], $starts[1], 0, [], []], 0);
    $dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));
    $dists[$starts[0]][$starts[1]] = 0;
    $visited = array_fill(0, $n, array_fill(0, $n, false));

    $ys = [1, 0 , -1, 0];
    $xs = [0, 1, 0, -1];

    while($queue->isEmpty() === false) {
        [$y, $x, $dist, $cards, $has_cards] = $queue->extract();
        if($visited[$y][$x]) {
            continue;
        }
        $visited[$y][$x] = true;

        // カード取得
        $card = $grids[$y][$x];
        if(isset($has_cards[$card]) === false) {
            $cards[] = $card;
            $grids[$y][$x] = -1;
            $has_cards[$card] = true;
        }

        // 発見
        if(($y !== $starts[0] || $x !== $starts[1]) && $card === $start_card) {
            $nexts = [$y, $x];
            $next_card = array_pop($cards);
            return [$nexts, $next_card, $dist];
        }

        for($dir = 0; $dir < 4; $dir++) {
            $neighbor_y = $y + $ys[$dir];
            $neighbor_x = $x + $xs[$dir];
            // 範囲外
            if($neighbor_y < 0 || $neighbor_y >= $n || $neighbor_x < 0 || $neighbor_x >= $n) {
                continue;
            }

            // 距離
            $neighbor_dist = $dist + 1; // カードの重み計算
            $neighbor_card = $grids[$neighbor_y][$neighbor_x];
            if($neighbor_card === -1) { // カードがない
                $neighbor_dist = $dist + 5;
            } else if(isset($has_cards[$neighbor_card]) === true) { // 持っている
                if($start_card === $neighbor_card) { // 最初のカード
                    $neighbor_dist = $dist + 1;
                } else {
                    $neighbor_dist = $dist + 5;
                }
            }
            if($dists[$neighbor_y][$neighbor_x] < $neighbor_dist) {
                continue;
            }

            $dists[$neighbor_y][$neighbor_x] = $neighbor_dist;
            $neighbor_cards = $cards;
            $neighbor_has_cards = $has_cards;
            $queue->insert([$neighbor_y, $neighbor_x, $neighbor_dist, $neighbor_cards, $neighbor_has_cards], -($neighbor_dist));
        }
    }

    return [null, null, null];
}







