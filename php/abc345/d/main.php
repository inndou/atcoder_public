<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $h, $w] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$abs = [];
for($i = 0; $i < $n; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $abs[] = [$a, $b];
}


$grids = array_fill(0, $h, array_fill(0, $w, false));
dfs(range(0, $n - 1), $grids, ['y' => -1, 'x' => -1, 'is_success' => null, 'is_complete' => null]);


function dfs(array $tile_indexes, array $grids, array $results) {
    global $abs, $h, $w;

    if($results['is_success'] === true) {
        $is_complete = true;
        for($i = 0; $i < $h; $i++) {
            for ($j = 0; $j < $w; $j++) {
                if($grids[$i][$j] === false) {
                    $is_complete = false;
                    break 2;
                }
            }
        }
        if($is_complete === true) {
            echo 'Yes' . PHP_EOL;
            exit;
        }
    }



    foreach ($tile_indexes as $key => $tile_index) {
        $tile_rests = array_merge(
            array_slice($tile_indexes, 0, $key),
            array_slice($tile_indexes, $key + 1)
        );

        $has_failure = false;
        for($i = 0; $i < 2; $i++) {
            // 縦横入れ替え
            if($i === 1) [$abs[$tile_index][1], $abs[$tile_index][0]] = [$abs[$tile_index][0], $abs[$tile_index][1]];
            // 埋める
            $results = fillGrids($abs[$tile_index][0], $abs[$tile_index][1], $grids);
            if(count($results) !== 0) {
                if ($results['is_success'] === true) {
                    dfs($tile_rests, $results['grid'], $results);
                } else {
                    $has_failure = true;
                }
            }
        }

        if($has_failure === false) { // 今回のタイルは使用しない
            dfs($tile_rests, $grids, ['y' => -1, 'x' => -1, 'is_success' => false]);
        }
    }
}
echo 'No' . PHP_EOL;


/**
 * 埋める
 * @param int $tile_h
 * @param int $tile_w
 * @param array $grids
 * @return array
 */
function fillGrids(int $tile_h, int $tile_w, array $grids): array {
    global $h, $w;
    for($i = 0; $i < $h; $i++) {
        for ($j = 0; $j < $w; $j++) {
            if($grids[$i][$j] === false) { // 左上から埋める
                for($k = 0; $k < $tile_h; $k++) {
                    for ($l = 0; $l < $tile_w; $l++) {
                        // 4重ループの用で実際には2重ループの計算量である
                        // 範囲外
                        if($i + $k >= $h || $j + $l >= $w ) {
                            return ['y' => $i, 'x' => $j, 'is_success' => false, 'grid' => []];
                        }

                        // 探索済み
                        if($grids[$i + $k][$j + $l] === true) {
                            return ['y' => $i, 'x' => $j, 'is_success' => false, 'grid' => []];
                        }

                        $grids[$i + $k][$j + $l] = true;
                    }
                }
                return ['y' => $i, 'x' => $j, 'is_success' => true, 'grid' => $grids];
            }
        }
    }
    return []; // 完成済み
}

/**
 * 空にする
 * @param int $tile_h
 * @param int $tile_w
 * @param array $grids
 * @param array $results
 */
function vacateGrids(int $tile_h, int $tile_w, array &$grids, array $results): void {
    global $h, $w;
    for($i = $results['y']; $i < $tile_h; $i++) {
        for($j = $results['x']; $j < $tile_w; $j++) {
            // fillGridsのis_successがfalseの場合、途中まで入っていることあり
            if($i >= $h || $j >= $w) continue;
            $grids[$i][$j] = false;
        }
    }
}



// 7個(しかも組合せ) * 10マスなので、ポリオミノ的な方法の場合TLEとなる


// 面積で枝刈り
// 回転して同じ場合、枝刈り厳密には(同じ形の組合せの場合)
// TODO 多分長方形の特徴を使わない場合、エラーとなる


// TODO 左上の空きマスに置けるパタンは7 * 2 = 14パタン(14!! = 2 ** 7 * 7! = 640000) これ掛ける 10 * 10 マス
// TODO 実装方法はdfs 又は 2 ** 7 とgeneratePermutationで全探索