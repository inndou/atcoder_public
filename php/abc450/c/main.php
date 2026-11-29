<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
for($y = 0; $y < $h; $y++) {
    $grids[] = str_split(trim(fgets(STDIN)));
}

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

$visiteds = array_fill(0, $h, array_fill(0, $w, false));
$ans = 0;
for($y = 0; $y < $h; $y++) {
    for($x = 0; $x < $w; $x++) {
        $has_out = false;
        $has_inc = false;
        dfs($y, $x, 0);
        if($has_inc === true && $has_out === true) {
            $ans--;
        }
    }
}
echo $ans . PHP_EOL;

function dfs(int $y, int $x, int $count) {
    global $ans, $grids, $visiteds, $xs, $ys, $h, $w, $has_out, $has_inc;

    if($grids[$y][$x] === '#') {
        return;
    }
    if($visiteds[$y][$x] === true) {
        return;
    }
    $visiteds[$y][$x] = true;

    if($count === 0) {
        $has_inc = true;
        $ans++;
    }

    for($dir = 0; $dir < 4; $dir++) {
        $neighbor_y = $y + $ys[$dir];
        $neighbor_x = $x + $xs[$dir];

        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            $has_out = true;
            continue;
        }

        // 壁
        if($grids[$neighbor_y][$neighbor_x] === '#') {
            continue;
        }

//        // 訪問済み
//        if($visiteds[$neighbor_y][$neighbor_x] === true) {
//            continue;
//        }
        dfs($neighbor_y, $neighbor_x, $count + 1);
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