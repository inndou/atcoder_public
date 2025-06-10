<?php

declare(strict_types = 1);

mt_srand(12345);

//[$n] = fscanf(STDIN, "%d");
/*
 * n: 20 パレットサイズ
 * k: 4 < k < 20 チューブの絵の具の種類
 * h: 1000 作成すべき色の数
 * t: 4000 <= t <= 64000 最大ターン数
 * d: 10 <= d <= 10000 チューブから1g出すコスト
 */
[$n, $k, $h, $t, $d] = fscanf(STDIN, "%d %d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));

/*
 * 色
 * c:
 * m;
 * d
 */
$cmy_owns = [];
for ($i = 0; $i < $k; $i++) {
    $stdin = trim(fgets(STDIN));
	$cmy_owns[] = array_map('floatval', explode(' ', $stdin));
}
$cmy_targets = [];
for ($i = 0; $i < $h; $i++) {
    $stdin = trim(fgets(STDIN));
    $cmy_targets[] = array_map('floatval', explode(' ', $stdin));
}


$wall_maker = new WallMaker($n);
$walls = $wall_maker->initialWall(1);

$palette_maker = new PaletteMaker($n, $cmy_owns);
$palettes = $palette_maker->initialPalette($k);

// パレットの修正
$removed_walls = [];
for($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $n - 1; $j++) {
        // ----------------------- 壁を追加 -----------------------
//        if($j % 3 === 1 || $j % 3 === 0) { // 横の壁
//        if($j % 5 === 0 || $j % 5 === 1 || $j % 5 === 2 || $j % 5 === 3) { // 横の壁
//        if(
//            $j % 10 === 0
//            || $j % 10 === 1
//            || $j % 10 === 2
//            || $j % 10 === 3
//            || $j % 10 === 4
//            || $j % 10 === 5
//            || $j % 10 === 6
//            || $j % 10 === 7
//            || $j % 10 === 8
//        ) { // 横の壁
        if(
            $j  === 0
            || $j === 1
            || $j === 2
            || $j === 3
            || $j === 4
            || $j === 5
            || $j === 6
            || $j === 7
            || $j === 8
            || $j === 10
            || $j === 11
            || $j === 12
            || $j === 13
            || $j === 15
            || $j === 16
            || $j === 18
        ) { // 横の壁
            $removed_walls[] = $palette_maker->uniteCell($walls, [$i, $j], [$i, $j + 1]);
        }
    }
    if($i % 2 === 0) {
        $removed_walls[] = $palette_maker->uniteCell($walls, [$i, 0], [$i + 1, 0]);
        $removed_walls[] = $palette_maker->uniteCell($walls, [$i, 10], [$i + 1, 10]);
        $removed_walls[] = $palette_maker->uniteCell($walls, [$i, 15], [$i + 1, 15]);
        $removed_walls[] = $palette_maker->uniteCell($walls, [$i, 18], [$i + 1, 18]);
    }
}

$wall_maker->outputAllWall($walls); // 壁の出力
$palette_maker->outputInitialPalette($palettes); // 初回のパレットの出力
//$wall_maker->outputRemovedWall($removed_walls); // 初回の壁の削除の出力(壁の出力と同時に出力されるので、コメントアウト)

$random_selector = new RandomSelector($cmy_owns); // ランダムセレクターの初期化
$action_sheets = [];
foreach ($cmy_targets as $target_count => $target_colors) {
    if($target_count >= 300 && $target_count % 100 === 0) {
        for ($k = 0; $k < 100; $k++) {
            // ----------------------- チューブを追加 -----------------------
            [$i, $j, $tube_type] = $random_selector->selectRandomTube();
            $action_sheets[$target_count][] = [1, $i, $j, $tube_type];
        }
    }

//    // ----------------------- 壁の追加 -----------------------
//    if(random_int(0, 99) < 5) { // 壁の追加が多すぎる場合、volumeが足りなくなる
//        [$i, $j, $i2, $j2] = $random_selector->selectRandomHorizontalWall();
//        $action_sheets[$target_count][] = [4, $i, $j, $i2, $j2]; // 上下の間にある壁
//    }
//    // ----------------------- 壁の追加 -----------------------
//    if(random_int(0, 99) < 5) { // 壁の追加が多すぎる場合、volumeが足りなくなる
//        [$i, $j, $i2, $j2] = $random_selector->selectRandomVerticalWall();
//        $action_sheets[$target_count][] = [4, $i, $j, $i2, $j2]; // 左右の間にある壁
//    }
//    // ----------------------- 壁の省略 -----------------------
//    if(random_int(0, 99) < 5) { // 壁の追加が多すぎる場合、volumeが足りなくなる
//        [$i, $j, $i2, $j2] = $random_selector->selectRandomHorizontalWall();
//        $action_sheets[$target_count][] = [5, $i, $j, $i2, $j2]; // 上下の間にある壁
//    }
//    // ----------------------- 壁の省略 -----------------------
//    if(random_int(0, 99) < 5) { // 壁の追加が多すぎる場合、volumeが足りなくなる
//        [$i, $j, $i2, $j2] = $random_selector->selectRandomVerticalWall();
//        $action_sheets[$target_count][] = [5, $i, $j, $i2, $j2]; // 左右の間にある壁
//    }

    // ----------------------- 色の選択 -----------------------
    // 常時追加
}

$palette_maker_base = clone $palette_maker; // パレットメーカーのベースを保存
$loop_num = 285;
$score_min = PHP_INT_MAX;
$action_sheet_mins = $action_sheets;
$action_number_total = 0;
foreach ($action_sheets as $action_sheet) {
    $action_number_total += count($action_sheet);
}
$wall_bases = $walls; // 壁のベースを保存

// 8857787

for($loop_count = 0; $loop_count < $loop_num; $loop_count++) {
    $action_sheets = $action_sheet_mins; // アクションシートの初期化
    $action_count_total = 0;
    $change_action_count = random_int(0, $action_number_total - 1);

    // ランダムにactionの入れ替え
    if($loop_count  !== 0) { // 初回との比較
        foreach ($action_sheets as $target_count => $action_rows) {
            if(count($action_rows) === 0) continue; // アクションがない場合はスキップ

            foreach ($action_rows as $action_count => $actions) {
                if($action_count_total !== $change_action_count) {// 指定したアクション総数出ない場合、スキップ
                    $action_count_total ++;
                    continue;
                }

                $query = $actions[0];

                if($query === 1) { // チューブ
                    $change_action_detail_count = random_int(0, 2);
                    // 1 $i $j $tupe_type
                    if($change_action_detail_count === 0) {
                        // アクションの省略
                        array_splice($action_sheets[$target_count], $action_count, 1);
                        $action_number_total--;
                    } else if($change_action_detail_count === 1) {
                        // アクションの変更
                        [$i, $j, $tube_type] = $random_selector->selectRandomTube(); // ランダムにチューブの位置と種類を選択
                        $action_sheets[$target_count][$action_count] = [1, $i, $j, $tube_type]; // チューブの追加
                    } else if($change_action_detail_count === 2) {
                        // アクションの追加(場所は移動)
                        [$i, $j, $tube_type] = $random_selector->selectRandomTube(); // ランダムにチューブの位置と種類を選択
                        $change_target_count = random_int(0, $n - 1); // ランダムにターゲットを選択
                        $action_sheets[$change_target_count][] = [1, $i, $j, $tube_type]; // チューブの追加
                        $action_number_total++;
                    }
                } else if($query === 4 || $query === 5) { // 壁の追加または省略
                    $change_action_detail_count = random_int(0, 2);
                    if($change_action_detail_count === 0) {
                        // アクションの省略
                        array_splice($action_sheets[$target_count], $action_count, 1);
                        $action_number_total--;
                    } else if($change_action_detail_count === 1) {
                        // アクションの変更
                        if(random_int(0, 1) === 0) {
                            [$i, $j, $i2, $j2] = $random_selector->selectRandomHorizontalWall(); // ランダムに上下の間にある壁の位置を選択
                        } else {
                            [$i, $j, $i2, $j2] = $random_selector->selectRandomVerticalWall(); // ランダムに左右の間にある壁の位置を選択
                        }
                        $action_sheets[$target_count][$action_count] = [$query, $i, $j, $i2, $j2];
                    } else if($change_action_detail_count === 2) {
                        // アクションの追加(場所は移動)
                        if(random_int(0, 1) === 0) {
                            [$i, $j, $i2, $j2] = $random_selector->selectRandomHorizontalWall(); // ランダムに上下の間にある壁の位置を選択
                        } else {
                            [$i, $j, $i2, $j2] = $random_selector->selectRandomVerticalWall(); // ランダムに左右の間にある壁の位置を選択
                        }
                        $change_target_count = random_int(0, $n - 1); // ランダムにターゲットを選択
                        $action_sheets[$change_target_count][] = [$query, $i, $j, $i2, $j2]; // チューブの削除
                        $action_number_total++;
                    }
                }

                if($change_action_count % 3 === 0) {
                    // アクションの追加
                    $hoge = random_int(0, 3);
                    if ($hoge === 0) {
                        [$i, $j, $i2, $j2] = $random_selector->selectRandomHorizontalWall(); // ランダムに上下の間にある壁の位置を選択
                        $hoga = 4;
                    } else if( $hoge === 1) {
                        [$i, $j, $i2, $j2] = $random_selector->selectRandomVerticalWall(); // ランダムに左右の間にある壁の位置を選択
                        $hoga = 4;
                    } else if ($hoge === 2) {
                        [$i, $j, $i2, $j2] = $random_selector->selectRandomHorizontalWall(); // ランダムに上下の間にある壁の位置を選択
                        $hoga = 5;
                    } else if( $hoge === 3) {
                        [$i, $j, $i2, $j2] = $random_selector->selectRandomVerticalWall(); // ランダムに左右の間にある壁の位置を選択
                        $hoga = 5;
                    }
                    $change_target_count = random_int(0, $n - 1); // ランダムにターゲットを選択
                    $action_sheets[$change_target_count][] = [$hoga, $i, $j, $i2, $j2]; // チューブの削除
                    $action_number_total++;
                }


                $action_count_total ++;
            }
        }

    }


    $error_score = 0; // エラーのスコア
    $add_cube_count = 0; // チューブの追加数
    $outputs = []; // 出力の初期化
    $palette_maker = clone $palette_maker_base; // パレットメーカーをクローン
    $walls = $wall_bases; // 壁のベースをクローン
    foreach ($cmy_targets as $target_count => $target_colors) {
        $nearest_root_cells = $palette_maker->findNearestColorRootCell($target_colors);
        if (count($nearest_root_cells) === 0) {
            $added_tubes[] = $palette_maker->addTube(0, 0, 0); // 仮にチューブを追加
            continue;
        }

        if (isset($action_sheets[$target_count])) {
            $action_rows = $action_sheets[$target_count];
            foreach ($action_rows as $actions) {
                $query = $actions[0];

                if ($query === 1) { // チューブの追加
                    // 1 $i $j $tupe_type
                    [$i, $j, $tube_type] = array_slice($actions, 1);
                    $added_tubes = [];
                    $added_tubes[] = $palette_maker->addTube($i, $j, $tube_type);
                    if (count($added_tubes[0]) > 0) {
                        $outputs[] = $palette_maker->outputAddedTube($added_tubes); // チューブの出力
                        $add_cube_count++;
                    }
                } else if ($query === 4) { // 壁の追加
                    // 4 $i1 $j1 $i2 $2j
                    [$i, $j, $i2, $j2] = array_slice($actions, 1);
                    $added_walls = [];
                    $added_walls[] = $palette_maker->separateCell($walls, [$i, $j], [$i2, $j2]);
                    if (count($added_walls[0]) > 0) {
                        $outputs[] = $wall_maker->outputChangedWall($added_walls); // 壁の出力
                    }
                } else if ($query === 5) { // 壁の省略
                    // 5 $i1 $j1 $i2 $2j
                    [$i, $j, $i2, $j2] = array_slice($actions, 1);
                    $removed_walls = [];
                    $removed_walls[] = $palette_maker->uniteCell($walls, [$i, $j], [$i2, $j2]);
                    if (count($removed_walls[0]) > 0) {
                        $outputs[] = $wall_maker->outputChangedWall($removed_walls); // 壁の出力
                    }
                }
            }
        }

        // ----------------------- 色の選択 -----------------------
        $nearest_root_cells = $palette_maker->findNearestColorRootCell($target_colors);
        $colors = $palette_maker->pickRootCellColor($nearest_root_cells);
        $i = $nearest_root_cells[0];
        $j = $nearest_root_cells[1];
        $outputs[] = $palette_maker->outputPickedCell([$nearest_root_cells]); // 渡すセルの出力
        $error_score += sqrt(
            ($target_colors[0] - $colors[0]) ** 2
            + ($target_colors[1] - $colors[1]) ** 2
            + ($target_colors[2] - $colors[2]) ** 2
        ); // エラーのスコアを計算
    }


    $add_cube_count += 400; // 初期のチューブの追加数
    $score = calculateScore($error_score, $d, $add_cube_count, $h); // スコアの出力

    if($score < $score_min) {
        $score_min = $score; // スコアの更新
        $action_sheet_mins = $action_sheets; // アクションシートの更新
    }
}

foreach ($outputs as $output) {
    if($output === '') continue;
    echo $output . PHP_EOL; // 出力
}

/**
 * @param $error_score
 * @param $d // チューブから1g出すコスト
 * @param $add_tube_count
 * @param $h // 作成すべき色の数
 * @return int
 */
function calculateScore($error_score, $d, $add_tube_count, $h): int {
    return 1 + $d * ($add_tube_count - $h) + intval(round($error_score * (10 ** 4)));
}

class RandomSelector{
    private array $_cmy_owns;

    public function __construct(array $cmy_owns) {
        $this->_cmy_owns = $cmy_owns; // 色の情報

    }

    /**
     * ランダムにチューブの位置と種類を選択する
     * @return array [i, j, tube_type]
     */
    public function selectRandomTube(): array {
        $tube_type = array_rand($this->_cmy_owns);
        $i = mt_rand(0, 19); // 0 ~ 19
        $j = mt_rand(0, 19); // 0 ~ 19
        return [$i, $j, $tube_type];
    }

    /**
     * ランダムに縦の壁の位置を選択する
     * @return array [i, j, i2, j2]
     */
    public function selectRandomHorizontalWall(): array {
        $i = mt_rand(0, 18); // 0 ~ 18
        $j = mt_rand(0, 19); // 0 ~ 19
        return[$i, $j, $i + 1, $j];
    }

    /**
     * ランダムに横の壁の位置を選択する
     * @return array [i, j, i2, j2]
     */
    public function selectRandomVerticalWall(): array {
        $i = mt_rand(0, 19); // 0 ~ 19
        $j = mt_rand(0, 18); // 0 ~ 18
        return [$i, $j, $i, $j + 1];
    }
}


// ------------------------- PaletteMaker ----------------------------------

class PaletteMaker {
    private int $_n; // 20 パレットサイズ
    private array $_cmy_owns; // 4 < k < 20 チューブの絵の具の種類
    private array $_root_cell_palettes = []; // パレット
    private UnionFind $_union_find;

    public function __construct($n, $cmos) {
        $this->_n = $n;
        $this->_cmy_owns = $cmos; // 色の情報
        // union_findの初期化
        $this->_union_find = new UnionFind($this->_n** 2);
    }

    public function separateCell(array &$walls, array $cell_xs, array $cell_ys): array {
        // バリデーション
        if(
            $cell_xs[0] < 0 || $cell_xs[1] < 0 || $cell_ys[0] < 0 || $cell_ys[1] < 0
            || $cell_xs[0] >= $this->_n || $cell_xs[1] >= $this->_n || $cell_ys[0] >= $this->_n || $cell_ys[1] >= $this->_n
        ) {
            throw new Exception('Invalid cell coordinates.');
        }

        $node_x = $this->convertIJToNode($cell_xs[0], $cell_xs[1]);
        $node_y = $this->convertIJToNode($cell_ys[0], $cell_ys[1]);

        // 隣のセルであるか
        if( abs($cell_xs[0] - $cell_ys[0]) + abs($cell_xs[1] - $cell_ys[1]) !== 1 ) {
            return [];
        }

        // 小さい順に入れ替える
        if($cell_xs[0] > $cell_ys[0] || ($cell_xs[0] === $cell_ys[0] && $cell_xs[1] > $cell_ys[1])) {
            [$cell_xs, $cell_ys] = [$cell_ys, $cell_xs];
        }

        // 壁がないか
        if( $cell_xs[0] === $cell_ys[0] ) { // iが同じ場合、横の壁
            if($walls[$cell_xs[0]][$cell_xs[1]] === 1) { // 左右の間にある壁
                return [];
            }
        } else {
            if($walls[$cell_xs[0] + 20][$cell_xs[1]] === 1) { // 上下の間にある壁
                return [];
            }
        }

        // 壁を作成後に別々の$root_cellに属するか
        /*
         * 壁を作成後に同一の$root_cellに属する場合、何もしない
         */
        $root_node = $this->_union_find->find($node_x); // $node_yも同様
        [$separate_root_i, $separate_root_j] = $this->convertNodeToIJ($root_node);
        $united_cell_pre = $this->_root_cell_palettes[$separate_root_i][$separate_root_j];

        // union_findの初期化
        $this->_union_find = new UnionFind($this->_n** 2);

        // 壁を追加する
        if ($cell_xs[0] === $cell_ys[0]) { // 左右の間にある壁
            $walls[$cell_xs[0]][$cell_xs[1]] = 1;
        } else {
            $walls[$cell_xs[0] + 20][$cell_xs[1]] = 1; // 上下の間にある壁
        }

        // 壁がない箇所を連結する
        for($i = 0; $i < $this->_n; $i++) {
            for ($j = 0; $j < $this->_n - 1; $j++) {
                if ($walls[$i][$j] === 0) { // 左右の間にある壁
                    $node_a = $this->convertIJToNode($i, $j);
                    $node_b = $this->convertIJToNode($i, $j + 1);
                    $this->_union_find->unite($node_a, $node_b);
                }
            }
        }
        for($i = 0; $i < $this->_n - 1; $i++) {
            for ($j = 0; $j < $this->_n; $j++) {
                if ($walls[$i + 20][$j] === 0) { // 上下の間にある壁
                    $node_a = $this->convertIJToNode($i, $j);
                    $node_b = $this->convertIJToNode($i + 1, $j);
                    $this->_union_find->unite($node_a, $node_b);
                }
            }
        }

        if( $this->_union_find->getIsUnited($node_x, $node_y) === false ) {
            $root_node_x = $this->_union_find->find($node_x);
            $root_node_y = $this->_union_find->find($node_y);
            $root_node_x_size = $this->_union_find->getRootNodeSize($root_node_x);
            $root_node_y_size = $this->_union_find->getRootNodeSize($root_node_y);
            [$separate_root_x_i, $separate_root_x_j] = $this->convertNodeToIJ($root_node_x);
            [$separate_root_y_i, $separate_root_y_j] = $this->convertNodeToIJ($root_node_y);

            // 双方に分離
            $this->_root_cell_palettes[$separate_root_x_i][$separate_root_x_j] = new UnitedCell();
            $this->_root_cell_palettes[$separate_root_y_i][$separate_root_y_j] = new UnitedCell();

            // $colors
            $this->_root_cell_palettes[$separate_root_x_i][$separate_root_x_j]->_colors = $united_cell_pre->_colors;
            $this->_root_cell_palettes[$separate_root_y_i][$separate_root_y_j]->_colors = $united_cell_pre->_colors;
            // $cells
            foreach ($united_cell_pre->_cells as $cell_value) {
                $i = $cell_value->_i;
                $j = $cell_value->_j;

                $cell = new Cell();
                $cell->_i = $i;
                $cell->_j = $j;
                $node_cell = $this->convertIJToNode($i, $j);

                if($this->_union_find->getIsUnited($root_node_x, $node_cell) === true) {
                    $this->_root_cell_palettes[$separate_root_x_i][$separate_root_x_j]->_cells[] = $cell;
                } else {
                    $this->_root_cell_palettes[$separate_root_y_i][$separate_root_y_j]->_cells[] = $cell;
                }
            }
            // $volume_max
            $this->_root_cell_palettes[$separate_root_x_i][$separate_root_x_j]->_volume_max
                = count($this->_root_cell_palettes[$separate_root_x_i][$separate_root_x_j]->_cells);
            $this->_root_cell_palettes[$separate_root_y_i][$separate_root_y_j]->_volume_max
                = count($this->_root_cell_palettes[$separate_root_y_i][$separate_root_y_j]->_cells);
            // $volume
            $volume_pre = $united_cell_pre->_volume;
            $this->_root_cell_palettes[$separate_root_x_i][$separate_root_x_j]->_volume
                = $volume_pre * $root_node_x_size / ($root_node_x_size + $root_node_y_size);
            $this->_root_cell_palettes[$separate_root_y_i][$separate_root_y_j]->_volume
                = $volume_pre * $root_node_y_size / ($root_node_x_size + $root_node_y_size);
        }

        return [$cell_xs, $cell_ys];
    }

    function uniteCell(array &$walls, array $cell_xs, array $cell_ys): array {
        // バリデーション
        if(
            $cell_xs[0] < 0 || $cell_xs[1] < 0 || $cell_ys[0] < 0 || $cell_ys[1] < 0
            || $cell_xs[0] >= $this->_n || $cell_xs[1] >= $this->_n || $cell_ys[0] >= $this->_n || $cell_ys[1] >= $this->_n
        ) {
            throw new Exception('Invalid cell coordinates.');
        }

        $node_x = $this->convertIJToNode($cell_xs[0], $cell_xs[1]);
        $node_y = $this->convertIJToNode($cell_ys[0], $cell_ys[1]);

        // 隣のセルであるか
        if( abs($cell_xs[0] - $cell_ys[0]) + abs($cell_xs[1] - $cell_ys[1]) !== 1 ) {
            return [];
        }

        // 小さい順に入れ替える
        if($cell_xs[0] > $cell_ys[0] || ($cell_xs[0] === $cell_ys[0] && $cell_xs[1] > $cell_ys[1])) {
            [$cell_xs, $cell_ys] = [$cell_ys, $cell_xs];
        }

        // 壁があるか
        if( $cell_xs[0] === $cell_ys[0] ) { // iが同じ場合、横の壁
            if($walls[$cell_xs[0]][$cell_xs[1]] === 0) { // 横の壁;
                return [];
            }
        } else {
            if($walls[$cell_xs[0] + 20][$cell_xs[1]] === 0) { // 縦の壁
                return [];
            }
        }

        // 壁を略前に別々の$root_cellに属するか
        /*
         * 壁を省略前に同一の$root_cellに属する場合、何もしない(壁の作成のみ)
         */
        if( $this->_union_find->getIsUnited($node_x, $node_y) === false ) {
            // $root_cellを連結する
            $root_node_x = $this->_union_find->find($node_x);
            $root_node_y = $this->_union_find->find($node_y);
            $root_node_xys = [$root_node_x => true, $root_node_y => true];
            $this->_union_find->unite($node_x, $node_y);
            $root_node = $this->_union_find->find($node_x);
            $root_node_size = $this->_union_find->getRootNodeSize($root_node);
            [$root_i, $root_j] = $this->convertNodeToIJ($root_node);
            unset($root_node_xys[$root_node]);
            $remove_root_node = key($root_node_xys);
            [$remove_root_i, $remove_root_j] = $this->convertNodeToIJ($remove_root_node);
            // 残す方に結合
            // $colors
            $this->_root_cell_palettes[$root_i][$root_j]->_colors
                = $this->mixColors(
                $this->_root_cell_palettes[$root_i][$root_j]->_colors,
                $this->_root_cell_palettes[$remove_root_i][$remove_root_j]->_colors,
                $this->_root_cell_palettes[$root_i][$root_j]->_volume,
                $this->_root_cell_palettes[$remove_root_i][$remove_root_j]->_volume
            );
            // $cells
            $this->_root_cell_palettes[$root_i][$root_j]->_cells
                = array_merge($this->_root_cell_palettes[$root_i][$root_j]->_cells, $this->_root_cell_palettes[$remove_root_i][$remove_root_j]->_cells);
            // $volume
            $this->_root_cell_palettes[$root_i][$root_j]->_volume
                += $this->_root_cell_palettes[$remove_root_i][$remove_root_j]->_volume;
            // $volume_max
            $this->_root_cell_palettes[$root_i][$root_j]->_volume_max
                += $this->_root_cell_palettes[$remove_root_i][$remove_root_j]->_volume_max;
            // 省略する方のパレットを削除
            unset($this->_root_cell_palettes[$remove_root_i][$remove_root_j]);
        }

        // 壁を省略する
        if ($cell_xs[0] === $cell_ys[0]) { // 横の壁
            $walls[$cell_xs[0]][$cell_xs[1]] = 0;
        } else { // 縦の壁
            $walls[$cell_xs[0] + 20][$cell_xs[1]] = 0;
        }

        return [$cell_xs, $cell_ys];
    }

    /**
     * 色の混合
     */
    private function mixColors($colors1, $colors2, $volume1, $volume2): array {
        if( $volume1 + $volume2 <= 0 ) {
            return [0, 0, 0]; // 色の初期化
        }
        $mixed_colors = [];
        for($i = 0; $i < 3; $i++) {
            $mixed_colors[] = ($colors1[$i] * $volume1 + $colors2[$i] * $volume2) / ($volume1 + $volume2);
        }
        return $mixed_colors;
    }

    private function convertIJToNode(int $i, int $j): int {
        return $i * $this->_n + $j; // 0 ~ 399
    }

    private function convertNodeToIJ(int $node): array {
        $i = intdiv($node, $this->_n); // 0 ~ 19
        $j = $node % $this->_n; // 0 ~ 19
        return [$i, $j];
    }

    function findNearestColorRootCell(array $colors, int $volume_rest_min = 1): array {
        $nearest_root_cells = []; // 初期値
        $distance_min = PHP_INT_MAX;
        foreach ($this->_root_cell_palettes as $i => $j_united_cells) {
            foreach ($j_united_cells as $j => $united_cell) {
                $volume = $united_cell->_volume;
                $volume_max = $united_cell->_volume_max;
                if ($volume < $volume_rest_min) { // 量が足りない場合、抜け出す
                    continue;
                }

                $distance = 0;
                for($k = 0; $k < count($colors); $k++) {
                    $distance += pow($united_cell->_colors[$k] - $colors[$k], 2);
                }
                $distance = sqrt($distance);

                if ($distance < $distance_min) {
                    $distance_min = $distance;
                    $nearest_root_cells = [$i, $j];
                }
            }
        }
        return $nearest_root_cells;
    }

    /**
     * 色を選択する(パレットから量を減らす)
     * @param array $root_cells
     * @return array
     */
    public function pickRootCellColor(array $root_cells): array {
        [$i, $j] = $root_cells;
        $united_cell = $this->_root_cell_palettes[$i][$j];
        $united_cell->_volume--; // 1g減らす
        return $united_cell->_colors;
    }

    /**
     * 渡すセルの出力
     * @param array $picked_cells
     */
    public function outputPickedCell(array $picked_cells, $need_output_instance = false): string {
        if(count($picked_cells) === 0) {
            return ''; // セルがない場合、抜け出す
        }
        foreach ($picked_cells as $picked_cell_values) {
            $i = $picked_cell_values[0];
            $j = $picked_cell_values[1];

            if($need_output_instance) {
                echo "2 {$i} {$j}" . PHP_EOL;
            }
        }
        return "2 {$i} {$j}";
    }


    /**
     * 初期パレットを作成
     * @param $tube_type_num 4 < k < 20 絵の具の種類
     * @return array
     */
    public function initialPalette($tube_type_num, $initialize_count_max = 400): array {
        $this->_root_cell_palettes = []; // パレットの初期化

        for($cell_count = 0; $cell_count < $this->_n ** 2; $cell_count++) {
            if ($cell_count >= $initialize_count_max) {
                return $this->_root_cell_palettes; // 出力数の上限に達したら終了
            }

            // チューブの種類毎
            $i = intdiv($cell_count, $this->_n); // 0 ~ 19
            $j = $cell_count % $this->_n; // 0 ~ 19

            // チューブの決定
            $tube_type_count = mt_rand(0, $tube_type_num - 1);

            $cell = new Cell();
            $cell->_i = $i;
            $cell->_j = $j;

            $united_cell = new UnitedCell();
            $united_cell->_initial_tube_type = $tube_type_count; // 初期チューブの種類
            $united_cell->_colors = $this->_cmy_owns[$tube_type_count]; // 色の情報
            $united_cell->_root_cells[] = $cell;
            $united_cell->_cells[] = $cell;
            $united_cell->_volume = 1; // 1g
            $united_cell->_volume_max = 1; // 1g
            $this->_root_cell_palettes[$i][$j] = $united_cell;
        }

        return $this->_root_cell_palettes;
    }

    /**
     * パレットを出力
     * @param int $paint_max
     * @return void
     */
    public function outputInitialPalette(array $root_cell_palettes, $output_count_max = 400): void {
        if(count($root_cell_palettes) === 0) {
            $root_cell_palettes = $this->_root_cell_palettes; // パレットの初期化
        }
        $output_count = 0;
        for($i = 0; $i < $this->_n; $i++) {
            for ($j = 0; $j < $this->_n; $j++) {
                if( $output_count >= $output_count_max) {
                    return; // 出力数の上限に達したら終了
                }

                $united_cell = $root_cell_palettes[$i][$j];
                // パレットの出力
                echo "1 {$i} {$j} {$united_cell->_initial_tube_type}" . PHP_EOL;
                $output_count++;
            }
        }
    }

    public function addTube(int $i, int $j, int $tube_type): array {
        // 追加の情報
        $colors = $this->_cmy_owns[$tube_type];
        $volume = 1;

        // 追加先の情報
        $node = $this->convertIJToNode($i, $j);
        $root_node = $this->_union_find->find($node);
        [$root_i, $root_j] = $this->convertNodeToIJ($root_node);

        if ($this->_root_cell_palettes[$root_i][$root_j]->_volume > $this->_root_cell_palettes[$root_i][$root_j]->_volume_max - 1) {
            // スペースが足りない場合、抜け出す
            return [];
        }

        // 追加
        $this->_root_cell_palettes[$root_i][$root_j]->_colors
            = $this->mixColors(
                $this->_root_cell_palettes[$root_i][$root_j]->_colors,
                $colors,
                $this->_root_cell_palettes[$root_i][$root_j]->_volume,
                $volume
            );
        $this->_root_cell_palettes[$root_i][$root_j]->_volume += $volume;
        return [$i, $j, $tube_type];
    }

    public function outputAddedTube(array $added_tubes, $need_output_instance = false): string {
        if(count($added_tubes) === 0) {
            return ''; // チューブがない場合、抜け出す
        }
        foreach ($added_tubes as $added_tube_values) {
            $i = $added_tube_values[0];
            $j = $added_tube_values[1];
            $tube_type = $added_tube_values[2];

            if($need_output_instance) {
                echo "1 {$i} {$j} {$tube_type}" . PHP_EOL;
            }
        }
        return "1 {$i} {$j} {$tube_type}";
    }

    public function __clone()
    {
        // UnionFind はオブジェクトなので clone する
        $this->_union_find = clone $this->_union_find;

        // _root_cell_palettes は二维配列で UnitedCell インスタンスを保持しているので
        // 全ての UnitedCell と、さらにその中の Cell 配列も clone してやる
        $newPalettes = [];
        foreach ($this->_root_cell_palettes as $i => $row) {
            foreach ($row as $j => $uCell) {
                // UnitedCell を複製
                $newCell = clone $uCell;

                // UnitedCell::_cells (Cell インスタンスの配列) も深く複製
                $newCell->_cells = array_map(
                    fn(Cell $c) => clone $c,
                    $uCell->_cells
                );

                // UnitedCell::_root_cells も同様に複製
                $newCell->_root_cells = array_map(
                    fn(Cell $c) => clone $c,
                    $uCell->_root_cells
                );

                $newPalettes[$i][$j] = $newCell;
            }
        }
        $this->_root_cell_palettes = $newPalettes;
    }
}

class UnitedCell {
    public int $_initial_tube_type = 0; // 初期チューブの種類
    public array $_colors = [];
    public array $_root_cells = [];
    public array $_cells = [];
    public float $_volume = 0;
    public int $_volume_max = 0;
}

class Cell
{
    public int $_i; // 行
    public int $_j; // 列
}

// ------------------------- WallMaker ----------------------------------
class WallMaker {
    private int $_n; // 20 パレットサイズ
    private array $_walls = []; // 壁

    public function __construct($n) {
        $this->_n = $n;
    }


    // 初期壁を作成
    public function initialWall($base_wall = 0): array {
        $this->_walls = []; // 壁の初期化
        for($i = 0; $i < $this->_n; $i++) { // 19 * 20a
            $wall_values = [];
            for ($j = 0; $j < $this->_n - 1; $j++) {
                $wall_values[] = $base_wall;
            }
            $this->_walls[] = $wall_values;
        }

        for ($i = 0; $i < $this->_n - 1; $i++) { // 20 * 19
            $wall_values = [];
            for ($j = 0; $j < $this->_n; $j++) {
                $wall_values[] = $base_wall;
            }
            $this->_walls[] = $wall_values;
        }
        return $this->_walls;
    }

    // 壁を出力
    public function outputAllWall($walls = []): void {
        if(count($walls) === 0) {
            $walls = $this->_walls; // 壁の初期化
        }
        foreach ($walls as $wall_values) {
            echo implode(' ', $wall_values) . PHP_EOL;
        }
    }

    public function outputChangedWall(array $removed_walls, $need_output_instance = false): string {
        if(count($removed_walls) === 0) {
            return '';
        }
        $points = [];
        foreach ($removed_walls as $removed_wall_values) {
            foreach ($removed_wall_values as $wall_values) {
                $i = $wall_values[0];
                $j = $wall_values[1];
                $points[] = $i;
                $points[] = $j;
            }

            if($need_output_instance) {
                echo "4 " . implode(' ', $points) . PHP_EOL;
            }
        }
        return "4 " . implode(' ', $points);
    }
}





























class UnionFind {
    // 根の頂点数
    private array $_root_node_sizes;
    private array $_nood_root_nodes;

    public function __construct(int $n) {
        $this->_root_node_sizes = array_fill(0, $n, 1);
        $this->_nood_root_nodes = array_fill(0, $n, -1);
    }

    /*
     * 根を探す
     * (経路圧縮も同時に実行)
     * @param int $node
     * @return int
     */
    public function find(int $node): int {
        // 根の場合、自身を戻す
        if ($this->_nood_root_nodes[$node] == -1) {
            return $node;
        } else { // 根でない場合
            $nodes = [];
            // 親ノードを順繰り根に向かって進む
            while ($this->_nood_root_nodes[$node] >= 0) {
                // 順番に注意
                $nodes[] = $node;
                $node = $this->_nood_root_nodes[$node];
            }
            // 順繰り進んだすべてのノードの根を変更
            foreach ($nodes as $node_value) {
                // {注意} 右辺を$this->_nood_root_nodes[$node]としない(-1が入ることがある)
                $this->_nood_root_nodes[$node_value] = $node;

            }
            return $node;
        }
    }

    /**
     * 2つの頂点を連結する
     * @param int $node_x
     * @param int $node_y
     * @return bool 連結出来たかどうか
     */
    public function unite(int $node_x, int $node_y): bool {
        // 代表値 (木の根) を求める
        $root_x = $this->find($node_x);
        $root_y = $this->find($node_y);

        // すでに同じ集合に属するときは何もしない
        if ($root_x === $root_y) {
            return false;
        }

//        // 根の頂点数が多きいものに小さいものを連結(木を低く保つ)
//        // (根の頂点数が小さいものの代表値(根)が大きいものになる)
//        if ($this->_root_node_sizes[$root_x] < $this->_root_node_sizes[$root_y]) {
//            [$root_x, $root_y] = [$root_y, $root_x];
//        }
        // 再現性をもたらすために、アルゴリズムの修正
        if ($root_x < $root_y) {
            [$root_x, $root_y] = [$root_y, $root_x];
        }

        // 左の木が低い
        $this->_nood_root_nodes[$root_y] = $root_x;
        $this->_root_node_sizes[$root_x] += $this->_root_node_sizes[$root_y];

        return true;
    }

    /**
     * 2つの頂点が連結しているかどうか
     * @param int $node_x
     * @param int $node_y
     * @return bool
     */
    public function getIsUnited(int $node_x, int $node_y): bool {
        $node_x = $this->find($node_x);
        $node_y = $this->find($node_y);
        return $node_x == $node_y;
    }

    /**
     * 頂点が連結している根の頂点数
     * @param int $node_x
     * @return int
     */
    public function getRootNodeSize(int $node_x): int {
        return $this->_root_node_sizes[$this->find($node_x)];
    }
}

