<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$grids = [];
while ($stdin = trim(fgets(STDIN))) {
	$grids[] = array_map('intval', explode(' ', $stdin));
}

$n = 3;
$states = array_fill(0, 3, array_fill(0, 3, 0));

/**
 * @param array $states 1: 今の手番の人, -1:次の手番の人, 0: 空きマス
 * @return bool その状態から次の手番の人が勝てるかが戻ってくる
 * @throws Exception
 */
function dfs(array $states): bool {
    global $grids, $n;

    // 再帰完了条件
    $is_completed = true;
    for($i = 0; $i < $n; $i++) {
        for($j = 0; $j < $n; $j++) {
            if($states[$i][$j] === 0) {
                $is_completed = false;
            }
        }
    }
    if($is_completed === true) {
        // スコアによる勝利判定
        // 反転させているので今の手番の人が勝てるか
        $score = 0;
        for($i = 0; $i < $n; $i++) {
            for($j = 0; $j < $n; $j++) {
                // $statesの-1,1で正負
                $score += $states[$i][$j] * $grids[$i][$j];
            }
        }
        return $score > 0;
    }

    for($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            if($states[$i][$j] === 0) {
                // 今回のマス
                $state_tmps = $states;
                $state_tmps[$i][$j] = 1;

                // oxによる勝利判定
                if (isWin($state_tmps)) {
                    return true;
                }

                // 次の手番用の$statesの正負の入れ替え
                for ($k = 0; $k < $n; $k++) {
                    for ($l = 0; $l < $n; $l++) {
                        $state_tmps[$k][$l] = -$state_tmps[$k][$l];
                    }
                }

                $result = dfs($state_tmps);
                if ($result === false) {
                    return true;
                }
            }
        }
    }

    return false;
}

if(dfs($states) === true) {
    echo 'Takahashi' . PHP_EOL;
} else {
    echo 'Aoki' . PHP_EOL;
}

// oxによる勝敗判定
function isWin(array $states): bool  {
    global $n;

    for($repeat_count = 0; $repeat_count < 2; $repeat_count++) {
        // 縦
        for ($i = 0; $i < $n; $i++) {
            $is_win = true;
            for ($j = 0; $j < $n; $j++) {
                if ($states[$i][$j] !== 1) $is_win = false;
            }
            if ($is_win === true) return true;
        }
        // 斜め
        if($states[0][0] === 1 && $states[1][1] === 1 && $states[2][2] === 1) return true;

        // 90回転
        $state_tmps = $states;
        for ($j = 0; $j < $n; $j++) {
            for ($k = 0; $k < $n; $k++) {
                $states[$j][$k] = $state_tmps[$n - $k - 1][$j];
            }
        }
    }

    return false;
}


// TODO 20251002 dfs($states 1: 今の手番の人, -1:次の手番の人, 0: 空きマス) :その状態から次の手版の人が勝てるか？ bool(人によって切り替える必要がない)
// TODO 次がfalse が一つでもあれば true
// TODO 別解法: 三目並んだ場合、無限点。dfs($grid): -(その状態から次の手版の人取れる最大)

// TODO 20251002 結果の全パターンからさかのぼってdp

//$dps = [];
//// TODO takahashi 先手
//$combinations = generateAllCombinations('012345678', 5);
//foreach($combinations as $t_node) {
//    // 勝敗判定
//    // $a_nodeの作成
//    $grids = array_fill(0, 3, array_fill(0, 3, false));
//    $a_nodes = array_fill(0, 9, true);
//    for($i = 0; $i < 5; $i++) {
//        [$y, $x] = unpackNode(3, $t_node[$i]);
//        $grids[$y][$x] = true;
//        $a_nodes[$t_node[$i]] = false;
//    }
//
//    $a_node = implode('', array_keys(array_filter($a_nodes, fn($x) => $x === true)));
//    $is_win = judgeWin($grids);
//    $dps[8]["{$t_node}:{$a_node}"] = $is_win;
//}
//
//// その状態から次の手版の人が勝てるか
//function judgeWin(array $grids): bool {
//    global $as;
//    // 縦横斜め
//    if(
//        ($grids[0][0] === true && $grids[1][0] === true && $grids[2][0] === true) // 縦
//        || ($grids[0][1] === true && $grids[1][1] === true && $grids[2][1] === true)
//        || ($grids[0][2] === true && $grids[1][2] === true && $grids[2][2] === true)
//        || ($grids[0][0] === true && $grids[0][1] === true && $grids[0][2] === true) // 横
//        || ($grids[1][0] === true && $grids[1][1] === true && $grids[1][2] === true)
//        || ($grids[2][0] === true && $grids[2][1] === true && $grids[2][2] === true)
//        || ($grids[0][0] === true && $grids[1][1] === true && $grids[2][2] === true) // 斜め
//        || ($grids[2][0] === true && $grids[1][1] === true && $grids[0][1] === true)
//    ) {
//        return false;
//    }
//
//    // スコア
//    $t_score = 0;
//    for($i = 0; $i < 3; $i++) {
//        for($j = 0; $j < 3; $j++) {
//            $a = $as[$i][$j];
//            if($grids[$i][$j] === true) {
//                $t_score += $a;
//            } else {
//                $t_score -= $a;
//            }
//        }
//    }
//
//    if($t_score > 0) {
//        return false;
//    } else {
//        return true;
//    }
//}
//
//function generateAllCombinations(string $text, int $k, int $start = 0, string $prefix = ''): array {
//    $text_length = strlen($text);
//
//    // 再帰完了条件
//    if ($k === 0) {
//        return [$prefix];
//    }
//
//    $combinations = [];
//    for ($i = $start; $i < $text_length - ($k - 1); $i++) { // $kが増えるごとループ長さは増えている
//        $char = $text[$i]; // 1文字選択
//        $prefix_char = $prefix . $char; // 接頭語
//
//        $all_combinations = generateAllCombinations($text, $k - 1, $i + 1, $prefix_char);
//        $combinations = array_merge($combinations, $all_combinations);
//    }
//    return $combinations;
//}
//
//
//function packNode(int $w, int $y, int $x): int {
//    return $y * $w * $x;
//
//}
//
//function unpackNode(int $w, int $node): array {
//    return [intdiv($node, $w), $node % $w];
//
//}
//
////$useds = [
////    '0:0' => false,
////    '0:1' => false,
////    '0:2' => false,
////    '1:0' => false,
////    '1:1' => false,
////    '1:2' => false,
////    '2:0' => false,
////    '2:1' => false,
////    '2:2' => false,
////];
////function dfs() {
////    global $useds;
////
////    for($y = 0; $y < 3; $y++) {
////        for($x = 0; $x < 3; $x++) {
////            // 使用済み
////            if ($useds[$y][$x] === true) {
////                continue;
////            }
////            $useds["{$y}:{$x}"] = true;
////
////            // 最適に行動した場合、打てるかどうか TODO 数値・位置も含めて最適かはわからない
//////            cf. https://manabitimes.jp/math/1385 TODO 位置の最適はわかる
////            // TODO 貪欲？
////            // TODO grundyは使用できない
////
////            dfs();
////        }
////    }
////}
//
//
//
//
//
////function generateAllPermutations(string $text): array {
////
////    $text_length = strlen($text);
////
////    // 再起完了条件
////    if ($text_length <= 1) {
////        return [$text];
////    }
////
////    $permutations = [];
////    for ($i = 0; $i < $text_length; $i++) {
////        $char = $text[$i]; // 1文字選択
////        $remain_char = substr($text, 0, $i) . substr($text, $i + 1); // 残りの文字列
////
////        $all_permutations = generateAllPermutations($remain_char);
////        foreach ($all_permutations as $permutation) {
////            $permutations[] = $char . $permutation;
////        }
////    }
////
////    return $permutations;
////}
//
//