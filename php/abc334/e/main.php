<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$grids = [];
while ($stdin = trim(fgets(STDIN))) {
	$grids[] = str_split($stdin);
}


$mod = 998244353;
$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

// uf
$uf = new UnionFind($h * $w);
for($y = 0; $y < $h; $y++) {
    for($x = 0; $x < $w; $x++) {
        if($grids[$y][$x] == '#') {
            $node = packNode($y, $x, $w);
            for($dir = 0; $dir < 4; $dir++) {
                $neighbor_y = $y + $ys[$dir];
                $neighbor_x = $x + $xs[$dir];
                if(isset($grids[$neighbor_y][$neighbor_x]) === true && $grids[$neighbor_y][$neighbor_x] == '#') {
                    $neighbor_node = packNode($neighbor_y, $neighbor_x, $w);
                    $uf->unite($node, $neighbor_node);
                }
            }
        }
    }
}

// 連結性分数
$link_num = 0;
for($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        if($grids[$y][$x] == '#') {
            $node = packNode($y, $x, $w);
            if($uf->getIsRootNode($node)) {
                $link_num++;
            }
        }
    }
}

$numerator = 0;
$denominator = 0;
for($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        if ($grids[$y][$x] === '.') {
            $denominator++;

            $node = packNode($y, $x, $w);
            $root_node_set = [];
            for($dir = 0; $dir < 4; $dir++) {
                $neighbor_y = $y + $ys[$dir];
                $neighbor_x = $x + $xs[$dir];
                if(isset($grids[$neighbor_y][$neighbor_x]) === true && $grids[$neighbor_y][$neighbor_x] == '#') {
                    $neighbor_node = packNode($neighbor_y, $neighbor_x, $w);
                    $root_node = $uf->find($neighbor_node);
                    $root_node_set[$root_node] = true;
                }
            }
            if(count($root_node_set) === 0) {
                $numerator = ($numerator + $link_num + 1) % $mod;
            } else if(count($root_node_set) === 1) {
                $numerator = ($numerator + $link_num) % $mod;
            } else if(count($root_node_set) === 2) {
                $numerator = ($numerator + $link_num - 1) % $mod;
            } else if(count($root_node_set) === 3) {
                $numerator = ($numerator + $link_num - 2) % $mod;
            } else if(count($root_node_set) === 4) {
                $numerator = ($numerator + $link_num - 3) % $mod;
            }
        }
    }
}

echo $numerator * powMod($denominator, $mod - 2, $mod) % $mod . PHP_EOL;
//echo $numerator * gmp_invert($denominator, $mod) % $mod . PHP_EOL;

function powMod(int $base, int $exponent, int $mod): int {
    $result = 1;
    /*
     * for ($i = 0; $i < $i_max; $i++) {
     *     if (($exponent >> $i) & 1 === 1) {
     * の場合、$i_maxのエラーに夜上限を決める必要があるので、while文で客順で実行
     */
    while ($exponent > 0) {
        if (($exponent & 1) === 1) {
            $result = ($result * $base) % $mod;
        }
        $base = ($base * $base) % $mod;
        $exponent >>= 1;
    }
    return $result;
}


function packNode($y, $x, $w): int {
    return $y * $w + $x;
}

function unpackNode($node, $w): array{
    return [intdiv($node, $w), $node % $w];
}












//$ys = [1, 0, -1, 0];
//$xs = [0, 1, 0, -1];
//$node_max = $h * $w;
//$union_find = new UnionFind($node_max);
//for($y = 0; $y < $h; $y++) {
//    for($x = 0; $x < $w; $x++) {
//
//        // 赤色
//        if($grids[$y][$x] == '.') continue;
//
//        $node = $y * $w + $x;
//
//        for($k = 0; $k < 4; $k++) {
//            $neighbor_y = $y + $ys[$k];
//            $neighbor_x = $x + $xs[$k];
//            $neighbor_node = $neighbor_y * $w + $neighbor_x;
//
//            // 範囲外
//            if(isset($grids[$neighbor_y][$neighbor_x]) === false) continue;
//
//            // 赤色
//            if($grids[$neighbor_y][$neighbor_x] === '.') continue;
//
//            // 辺の追加
//            $union_find->unite($node, $neighbor_node);
//        }
//    }
//}
//
////print_r($grids);
////var_dump($grids);
//
//$roots = [];
//for($y = 0; $y < $h; $y++) {
//    for($x = 0; $x < $w; $x++) {
//        // 赤色
//        if ($grids[$y][$x] == '.') continue;
//
//        $node = $y * $w + $x;
//
//        if ($union_find->getIsRootNode($node) === true) {
//            $roots[] = $node;
//        };
//    }
//}
//$link_count = count($roots);
//$ans = 0;
//$cnt = 0;
//for($y = 0; $y < $h; $y++) {
//    for ($x = 0; $x < $w; $x++) {
//        // 赤色
//        if ($grids[$y][$x] === '#') continue;
//
//        $node = $y * $w + $x;
//
//        $neighbor_roots = [];
//        for ($k = 0; $k < 4; $k++) {
//            $neighbor_y = $y + $ys[$k];
//            $neighbor_x = $x + $xs[$k];
//            $neighbor_node = $neighbor_y * $w + $neighbor_x;
//
//            // 範囲外
//            if(isset($grids[$neighbor_y][$neighbor_x]) === false) continue;
//
//            // 赤色
//            if ($grids[$neighbor_y][$neighbor_x] === '.') continue;
//
//            $root_node = $union_find->find($neighbor_node);
////            echo $neighbor_node . PHP_EOL;
//            $neighbor_roots[$union_find->find($neighbor_node)] = true;
//        }
//
//        $ans += $link_count - count($neighbor_roots) + 1;
//        $cnt++;
//    }
//}
//
//$mod = 998244353;
////echo $ans . PHP_EOL;
////echo $cnt . PHP_EOL;
//echo $ans * gmp_invert($cnt, $mod) % $mod . PHP_EOL;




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

    /**
     * 根かどうか
     * @param int $node_x
     * @return bool
     */
    public function getIsRootNode(int $node_x): bool {
        if($this->_nood_root_nodes[$node_x] === -1) {
            return true;
        }
        return false;
    }
}



// TODO 20250909 基本となる連結数・実際の連結数までのunionfindの応用で時間を使っている