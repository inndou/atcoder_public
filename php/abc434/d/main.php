<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; $i++) {
    [$x, $y] = fscanf(STDIN, "%d %d");
    $x--; $y--;
    $graphs[$x][] = $y;
}

[$q] = fscanf(STDIN, "%d");
$node_colors = array_fill(0, $n, 0);
for($i = 0; $i < $q; $i++) {
    $queries = fscanf(STDIN, "%d %d");

    // 途中の経路はすべて到達可能
    if ($queries[0] === 1) {
        $node = $queries[1] - 1;
        $node_colors[$node] = 1;
    } else {

        $node = $queries[1] - 1;
        if($node_colors[$node] === 1) {
            echo 'Yes' . PHP_EOL;
            continue;
        }
        $visiteds = array_fill(0, $n, false);
        $is_black = dfs($graphs, $node, []);
        if($is_black) {
            echo 'Yes' . PHP_EOL;
        } else {
            echo 'No' . PHP_EOL;
        }
    }
}


function dfs(array $graphs, int $node, array $routes) {
    global $visiteds, $node_colors;

    if($node_colors[$node] === 1) {
        foreach($routes as $route_node) {
            $node_colors[$route_node] = 1;
        }
        return true;
    }

    foreach ($graphs[$node] as $neighbor_node) {
        // 探索済み
        if($visiteds[$neighbor_node]) {
            continue;
        }
        array_push($routes, $neighbor_node);
        if(dfs($graphs, $neighbor_node, $routes)) {
            return true;
        }
        array_pop($routes);
        return false;
    }


}

// dp? unionfindみたいな感じ
// dfsで計算量減らす方法? 一旦黒になったらくろのまま　







//class UnionFind {
//    // 根の頂点数
//    private array $_root_node_sizes;
//    private array $_nood_root_nodes;
//    private array $_root_node_colors;
//
//    public function __construct(int $n) {
//        $this->_root_node_sizes = array_fill(0, $n, 1);
//        $this->_nood_root_nodes = array_fill(0, $n, -1);
//        $this->_root_node_colors = array_fill(0, $n, 0);
//    }
//
//    /*
//     * 根を探す
//     * (経路圧縮も同時に実行)
//     * @param int $node
//     * @return int
//     */
//    public function find(int $node): int {
//        // 根の場合、自身を戻す
//        if ($this->_nood_root_nodes[$node] == -1) {
//            return $node;
//        } else { // 根でない場合
//            $nodes = [];
//            // 親ノードを順繰り根に向かって進む
//            while ($this->_nood_root_nodes[$node] >= 0) {
//                // 順番に注意
//                $nodes[] = $node;
//                $node = $this->_nood_root_nodes[$node];
//            }
//            // 順繰り進んだすべてのノードの根を変更
//            foreach ($nodes as $node_value) {
//                // {注意} 右辺を$this->_nood_root_nodes[$node]としない(-1が入ることがある)
//                $this->_nood_root_nodes[$node_value] = $node;
//            }
//            return $node;
//        }
//    }
//
//    public function setColorBlack(int $node): void {
//        $root_node = $this->find($node);
//        $this->_root_node_colors[$root_node] = 1;
//    }
//
//    public function getColor(int $node): int {
//        $root_node = $this->find($node);
//        return $this->_root_node_colors[$root_node];
//    }
//
//    /**
//     * 2つの頂点を連結する
//     * @param int $node_x
//     * @param int $node_y
//     * @return bool 連結出来たかどうか
//     */
//    public function unite(int $node_x, int $node_y): bool {
//        // 代表値 (木の根) を求める
//        $root_x = $this->find($node_x);
//        $root_y = $this->find($node_y);
//
//        // すでに同じ集合に属するときは何もしない
//        if ($root_x === $root_y) {
//            return false;
//        }
//
//        // 根の頂点数が多きいものに小さいものを連結(木を低く保つ)
//        // (根の頂点数が小さいものの代表値(根)が大きいものになる)
//        if ($this->_root_node_sizes[$root_x] < $this->_root_node_sizes[$root_y]) {
//            [$root_x, $root_y] = [$root_y, $root_x];
//        }
//
//        // 左の木が低い
//        $this->_nood_root_nodes[$root_y] = $root_x;
//        $this->_root_node_sizes[$root_x] += $this->_root_node_sizes[$root_y];
//
//        // いづれかが黒だったら黒
//        if($this->_root_node_colors[$root_y] === 1 or $this->_root_node_colors[$root_x] === 1) {
//            $this->_root_node_colors[$root_x] = 1;
//        }
//
//        return true;
//    }
//
//    /**
//     * 2つの頂点が連結しているかどうか
//     * @param int $node_x
//     * @param int $node_y
//     * @return bool
//     */
//    public function getIsUnited(int $node_x, int $node_y): bool {
//        $node_x = $this->find($node_x);
//        $node_y = $this->find($node_y);
//        return $node_x == $node_y;
//    }
//
//    /**
//     * 頂点が連結している根の頂点数
//     * @param int $node_x
//     * @return int
//     */
//    public function getRootNodeSize(int $node_x): int {
//        return $this->_root_node_sizes[$this->find($node_x)];
//    }
//
//    /**
//     * 根かどうか
//     * @param int $node_x
//     * @return bool
//     */
//    public function getIsRootNode(int $node_x): bool {
//        if($this->_nood_root_nodes[$node_x] === -1) {
//            return true;
//        }
//        return false;
//    }
//}
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
////$grid_num = 2000; // TODO
////
////$udlrs = [];
////for($i = 0; $i < $n; $i++) {
////    [$u, $d, $l, $r] = fscanf(STDIN, "%d %d %d %d");
////    $u--; $d--; $l--; $r--;
////    $udlrs[] = [$u, $d, $l, $r];
////}
////
////// imos
////$imos_forwards = array_fill(-1, $grid_num + 2, array_fill(0, $grid_num + 2, 0));
//////$imos_backwords = array_fill(-1, $grid_num + 2, array_fill(0, $grid_num + 1, 0));
////for($i = 0; $i < $n; $i++) {
////    [$u, $d, $l, $r] = $udlrs[$i];
////    // forward
////    $imos_forwards[$u][$l]++;
////    $imos_forwards[$u][$r + 1]--;
////    $imos_forwards[$d + 1][$l]--;
////    $imos_forwards[$d + 1][$r + 1]++;
//////    // backword
//////    $imos_backwords[$d][$r]++;
//////    $imos_backwords[$u - 1][$l - 1]--;
////}
////
////// cums
////$cum_forwards = array_fill(-1, $grid_num + 2, array_fill(-1, $grid_num + 2, 0));
////for($y = 0; $y <= $grid_num; $y++) {
////    for($x = 0; $x <= $grid_num; $x++) {
////        $cum_forwards[$y][$x] = $cum_forwards[$y][$x - 1] + $cum_forwards[$y - 1][$x] - $cum_forwards[$y - 1][$x - 1] + $imos_forwards[$y][$x];
////    }
////}
////
////$cum_1s = array_fill(-1, $grid_num + 2, array_fill(-1, $grid_num + 2, 0));
////$all_covered = 0;
////for($y = 0; $y <= $grid_num; $y++) {
////    for ($x = 0; $x <= $grid_num; $x++) {
////        $value_1 = 0;
////        if($cum_forwards[$y][$x] === 1) {
////            $value_1 = 1;
////        }
////        if($cum_forwards[$y][$x] >= 1) {
////            $all_covered++;
////        }
////        $cum_1s[$y][$x] = $cum_1s[$y][$x - 1] + $cum_1s[$y - 1][$x] - $cum_1s[$y - 1][$x - 1] + $value_1;
////    }
////}
////
////
////for($i = 0; $i < $n; $i++) {
////    [$u, $d, $l, $r] = $udlrs[$i];
////    $cum_1 = $cum_1s[$d][$r] - $cum_1s[$d][$l - 1] - $cum_1s[$u - 1][$r] + $cum_1s[$u - 1][$l - 1];
//////    echo $cum_1 . PHP_EOL;
////    echo 4000000 - $all_covered + $cum_1 . PHP_EOL;
////}
////
////
////
