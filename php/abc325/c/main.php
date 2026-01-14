<?php

//[$n] = fscanf(STDIN, "%d");
//[$s] = fscanf(STDIN, "%s");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$grids = [];
while ($stdin = trim(fgets(STDIN))) {
	$grids[] = str_split($stdin);
}

$visiteds = array_fill(0, $h, array_fill(0, $w, false));
$ys = [1, 0, -1, 0, 1, -1, -1, 1];
$xs = [0, 1, 0, -1, 1, 1, -1, -1];

$ans = 0;
for($y = 0; $y < $h; $y++) {
    for($x = 0; $x < $w; $x++) {
        // .
        if($grids[$y][$x] === '.') {
            continue;
        }

        // 探索済み
        if($visiteds[$y][$x] === true) {
            continue;
        }
        $visiteds[$y][$x] = true;
        dfs($grids, $y, $x);
        $ans++;
    }
}
echo $ans . PHP_EOL;

function dfs(array $grids, int $y, $x) {
    global $visiteds, $ylrs, $x_uniques, $h, $w;

    for($i = 0; $i < 8; $i++) {
        $neighbor_y = $y + $ylrs[$i];
        $neighbor_x = $x + $x_uniques[$i];

        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // .
        if($grids[$neighbor_y][$neighbor_x] === '.') {
            continue;
        }

        // 探索済み
        if($visiteds[$neighbor_y][$neighbor_x] === true) {
            continue;
        }

        $visiteds[$neighbor_y][$neighbor_x] = true;
        dfs($grids, $neighbor_y, $neighbor_x);
    }
}



//$ans = 0;
//for ($y = 0; $y < $h; $y++) {
//    for($x = 0; $x < $w; $x++) {
//        // センサーなし
//        if($maps[$y][$x] === '.') {
//            continue;
//        }
//
//        // 探索済み
//        if($visiteds[$y][$x] === true) {
//            continue;
//        }
//
//        $visiteds[$y][$x] = true;
//        dfs($y, $x);
//        $ans++;
//    }
//}
//echo $ans . PHP_EOL;
//
//function dfs($y, $x) {
//    global $maps, $useds, $adjacent_ys, $adjacent_xs, $h, $w;
//
//    for($i = 0; $i < 8; $i++) {
//        $neighbor_y = $adjacent_ys[$i] + $y ;
//        $neighbor_x = $adjacent_xs[$i] + $x;
//
//        // 範囲外
//        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
//            continue;
//        }
//
//        // センサーなし
//        if($maps[$neighbor_y][$neighbor_x] === '.') {
//            continue;
//        }
//
//        // 探索済み
//        if($useds[$neighbor_y][$neighbor_x] === true) {
//            continue;
//        }
//
//
//        $useds[$neighbor_y][$neighbor_x] = true;
//        dfs($neighbor_y, $neighbor_x);
//    }
//}
//
//
//
//
////$union_find = new UnionFind($h * $w);
////for($i = 0; $i < $h; $i++){
////    for($j = 0; $j < $w; $j++) {
////        $center = $maps[$i][$j];
////
////        if (isset($maps[$i][$j + 1])){
////            $right = $maps[$i][$j + 1];
////            if($center === '#' && $right === '#'){
////                $union_find->unite($w * $i + $j, $w * $i + $j + 1);
////            }
////        }
////
////        if(isset($maps[$i + 1][$j])) {
////            $down = $maps[$i + 1][$j];
////            if($center === '#' && $down === '#'){
////                $union_find->unite($w * $i + $j, $w * ($i + 1) + $j);
////            }
////        }
////
////        if(isset($maps[$i + 1][$j + 1])) {
////            $right_down = $maps[$i + 1][$j + 1];
////            if($center === '#' && $right_down === '#'){
////                $union_find->unite($w * $i + $j, $w * ($i + 1) + $j + 1);
////            }
////        }
////
////        if(isset($maps[$i + 1][$j - 1])) {
////            $left_down = $maps[$i + 1][$j - 1];
////            if($center === '#' && $left_down === '#'){
////                $union_find->unite($w * $i + $j, $w * ($i + 1) + $j - 1);
////            }
////        }
////    }
////}
////
////$ans = 0;
////for($i = 0; $i < $h; $i++) {
////    for ($j = 0; $j < $w; $j++) {
////        if($maps[$i][$j] === '#' && $union_find->getIsRootNode($w * $i + $j) === true){
////            $ans++;
////        }
////    }
////}
////echo $ans . PHP_EOL;
////
////
////
////
////
////
////
////class UnionFind {
////    // 根の頂点数
////    private array $_root_node_sizes;
////    private array $_nood_root_nodes;
////
////    public function __construct(int $n) {
////        $this->_root_node_sizes = array_fill(0, $n, 1);
////        $this->_nood_root_nodes = array_fill(0, $n, -1);
////    }
////
////    /*
////     * 根を探す
////     * (経路圧縮も同時に実行)
////     * @param int $node
////     * @return int
////     */
////    public function find(int $node): int {
////        // 根の場合、自身を戻す
////        if ($this->_nood_root_nodes[$node] == -1) {
////            return $node;
////        } else { // 根でない場合
////            $nodes = [];
////            // 親ノードを順繰り根に向かって進む
////            while ($this->_nood_root_nodes[$node] >= 0) {
////                // 順番に注意
////                $nodes[] = $node;
////                $node = $this->_nood_root_nodes[$node];
////            }
////            // 順繰り進んだすべてのノードの根を変更
////            foreach ($nodes as $node_value) {
////                // {注意} 右辺を$this->_nood_root_nodes[$node]としない(-1が入ることがある)
////                $this->_nood_root_nodes[$node_value] = $node;
////
////            }
////            return $node;
////        }
////    }
////
////    /**
////     * 2つの頂点を連結する
////     * @param int $node_x
////     * @param int $node_y
////     * @return bool 連結出来たかどうか
////     */
////    public function unite(int $node_x, int $node_y): bool {
////        // 代表値 (木の根) を求める
////        $root_x = $this->find($node_x);
////        $root_y = $this->find($node_y);
////
////        // すでに同じ集合に属するときは何もしない
////        if ($root_x === $root_y) {
////            return false;
////        }
////
////        // 根の頂点数が多きいものに小さいものを連結(木を低く保つ)
////        // (根の頂点数が小さいものの代表値(根)が大きいものになる)
////        if ($this->_root_node_sizes[$root_x] < $this->_root_node_sizes[$root_y]) {
////            [$root_x, $root_y] = [$root_y, $root_x];
////        }
////
////        // 左の木が低い
////        $this->_nood_root_nodes[$root_y] = $root_x;
////        $this->_root_node_sizes[$root_x] += $this->_root_node_sizes[$root_y];
////
////        return true;
////    }
////
////    /**
////     * 2つの頂点が連結しているかどうか
////     * @param int $node_x
////     * @param int $node_y
////     * @return bool
////     */
////    public function getIsUnited(int $node_x, int $node_y): bool {
////        $node_x = $this->find($node_x);
////        $node_y = $this->find($node_y);
////        return $node_x == $node_y;
////    }
////
////    /**
////     * 頂点が連結している根の頂点数
////     * @param int $node_x
////     * @return int
////     */
////    public function getRootNodeSize(int $node_x): int {
////        return $this->_root_node_sizes[$this->find($node_x)];
////    }
////
////    /**
////     * 根かどうか
////     * @param int $node_x
////     * @return bool
////     */
////    public function getIsRootNode(int $node_x): bool {
////        if($this->_nood_root_nodes[$node_x] === -1) {
////            return true;
////        }
////        return false;
////    }
////}
////
////
////////[$n] = fscanf(STDIN, "%d");
//////[$h, $w] = fscanf(STDIN, "%d %d");
////////$as = explode(' ', trim(fgets(STDIN)));
//////$maps = [];
//////while ($stdin = trim(fgets(STDIN))) {
//////	$maps[] = str_split($stdin);
//////}
//////
//////
//////$dir_ys = [1, 0, -1, 0, 1, -1, -1, 1];
//////$dir_xs = [0, -1, 0, 1, -1, -1, 1 ,1];
//////
//////for($i = 0; $i < $h; $i++) {
//////	for ($j = 0; $j < $w; $j++) {
//////
//////	}
//////}
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
//////$dir_ys = [0, -1, -1, -1];
//////$dir_xs = [-1, 0, -1, 1];
//////
//////$ans = 0;
//////$anss = array_fill(0, $h, array_fill(0, $w, 0));
//////for($i = 0; $i < $h; $i++) {
//////	for($j = 0; $j < $w; $j++) {
//////		$pos_cur = $maps[$i][$j];
//////		if($pos_cur === '#') {
//////			$has_group = false;
//////			foreach($dir_ys as $key => $dir_y) {
//////				$dir_x = $dir_xs[$key];
//////				if(isset($maps[$i + $dir_y][$j + $dir_x])){
//////					$pos_around = $maps[$i + $dir_y][$j + $dir_x];
//////					if($pos_around === '#') {
//////						$has_group = true;
//////						break;
//////					}
//////				}
//////			}
//////
//////			if($has_group === false) {
//////				$ans++;
//////				$anss[$i][$j]++;
//////			}
//////		}
//////	}
//////}
//////
//////echo $ans . PHP_EOL;