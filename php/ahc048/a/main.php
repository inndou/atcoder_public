<?php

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
$wall_maker->outputAllWall($walls);

$palette_maker = new PaletteMaker($n, $cmy_owns);
foreach ($cmy_targets as $target_connt => $colors) {
    $nearest_root_cells = $palette_maker->findNearestColorRootCell($colors);
    if(count($nearest_root_cells) === 0) { // パレットが空になったら再補充
        $palette_maker->initialPalette($k, count($cmy_targets) - $target_connt);
        $palette_maker->outputInitialPalette(count($cmy_targets) - $target_connt);
    }
    $nearest_root_cells = $palette_maker->findNearestColorRootCell($colors);
    $colors = $palette_maker->pickRootCellColor($nearest_root_cells);
    $i = $nearest_root_cells[0];
    $j = $nearest_root_cells[1];

    // パレットの出力
    echo "2 {$i} {$j}" . PHP_EOL;
}



// ------------------------- PaletteMaker ----------------------------------

class PaletteMaker {
    private int $_n; // 20 パレットサイズ
    private array $_cml_owns; // 4 < k < 20 チューブの絵の具の種類
    private array $_root_cell_palettes = []; // パレット
    private UnionFind $_union_find;

    public function __construct($n, $cmos) {
        $this->_n = $n;
        $this->_cml_owns = $cmos; // 色の情報
        // union_findの初期化
        $this->_union_find = new UnionFind($this->_n** 2);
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
    function pickRootCellColor(array $root_cells): array {
        [$i, $j] = $root_cells;
        $united_cell = $this->_root_cell_palettes[$i][$j];
        $united_cell->_volume--; // 1g減らす
        return $united_cell->_colors;
    }


    /**
     * 初期パレットを作成
     * @param $tube_type_num 4 < k < 20 絵の具の種類
     * @return void
     */
    public function initialPalette($tube_type_num, $initialize_count_max = 400): void {

        for($cell_count = 0; $cell_count < $this->_n ** 2; $cell_count++) {
            if ($cell_count >= $initialize_count_max) {
                return; // 出力数の上限に達したら終了
            }

            // チューブの種類毎
            $i = intdiv($cell_count, $this->_n); // 0 ~ 19
            $j = $cell_count % $this->_n; // 0 ~ 19

            // チューブの決定
            $tube_type_count = random_int(0, $tube_type_num - 1);

            $cell = new Cell();
            $cell->_i = $i;
            $cell->_j = $j;

            $united_cell = new UnitedCell();
            $united_cell->_initial_tube_type = $tube_type_count; // 初期チューブの種類
            $united_cell->_colors = $this->_cml_owns[$tube_type_count]; // 色の情報
            $united_cell->_root_cells[] = $cell;
            $united_cell->_cells[] = $cell;
            $united_cell->_volume = 1; // 1g
            $united_cell->_volume_max = 1; // 1g
            $this->_root_cell_palettes[$i][$j] = $united_cell;
        }
    }

    /**
     * パレットを出力
     * @param int $paint_max
     * @return void
     */
    public function outputInitialPalette($output_count_max = 400): void {
        $output_count = 0;
        for($i = 0; $i < $this->_n; $i++) {
            for ($j = 0; $j < $this->_n; $j++) {
                if( $output_count >= $output_count_max) {
                    return; // 出力数の上限に達したら終了
                }

                $united_cell = $this->_root_cell_palettes[$i][$j];
                // パレットの出力
                echo "1 {$i} {$j} {$united_cell->_initial_tube_type}" . PHP_EOL;
                $output_count++;
            }
        }
    }
}

class UnitedCell {
    public int $_initial_tube_type = 0; // 初期チューブの種類
    public array $_colors = [];
    public array $_root_cells = [];
    public array $_cells = [];
    public int $_volume = 0;
    public int $_volume_rest = 0;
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
        $this->_walls = [];
        for($i = 0; $i < $this->_n - 1; $i++) { // 19 * 20a
            $wall_values = [];
            for ($j = 0; $j < $this->_n; $j++) {
                $wall_values[] = $base_wall;
            }
            $this->_walls[] = $wall_values;
        }

        for ($i = 0; $i < $this->_n; $i++) { // 20 * 19
            $wall_values = [];
            for ($j = 0; $j < $this->_n - 1; $j++) {
                $wall_values[] = $base_wall;
            }
            $this->_walls[] = $wall_values;
        }
        return $this->_walls;
    }

    // 壁を出力
    public function outputAllWall($walls = []): void {
        if(count($walls) !== 0) {
            $this->_walls = $walls;
        }
        foreach ($this->_walls as $wall_values) {
            echo implode(' ', $wall_values) . PHP_EOL;
        }
    }
}

function makeDeliverColors(int $deliver_max): array
{
    $pass_colors = [];
    for ($i = 0; $i < $deliver_max; $i++) {
        $pass_colors[] = [2, 0, 0];
    }

    return $pass_colors;
}
function outputDeliverColors(array $pass_colors): void {
    global $h, $t, $pass_count;
    foreach ($pass_colors as $colors) {
        echo implode(' ', $colors) . PHP_EOL;

        $pass_count++;
        if( $pass_count >= min($t, $h) ) {
            exit;
        }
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

        // 根の頂点数が多きいものに小さいものを連結(木を低く保つ)
        // (根の頂点数が小さいものの代表値(根)が大きいものになる)
        if ($this->_root_node_sizes[$root_x] < $this->_root_node_sizes[$root_y]) {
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

