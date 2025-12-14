<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w ,$q] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$uf_hs = [];
for($i = 0; $i < $h; $i++) {
    $uf_hs[] = new UnionFind($w);
}
$uf_ws = [];
for($i = 0; $i < $w; $i++) {
    $uf_ws[] = new UnionFind($h);
}
$eraseds = array_fill(0, $h, array_fill(0, $w, false));


function erase(int $x, int $y) {
    global $uf_hs, $uf_ws, $eraseds, $inversion, $h, $w;
    if (0 <= $x && $x < $h && 0 <= $y && $y < $w) {

        // 渡されたマス自体を消す
        if ($eraseds[$x][$y] === true) {
            return;
        }
        $inversion--;
        $eraseds[$x][$y] = true;

        // 消されたマスが渡されたマスの隣接にある場合、連結する
        if ($y - 1 >= 0 && $eraseds[$x][$y - 1]) {
            $uf_hs[$x]->unite($y - 1, $y);
        }
        if ($y + 1 < $w && $eraseds[$x][$y + 1]) {
            $uf_hs[$x]->unite($y, $y + 1);
        }
        if ($x - 1 >= 0 && $eraseds[$x - 1][$y]) {
            $uf_ws[$y]->unite($x - 1, $x);
        }
        if ($x + 1 < $h && $eraseds[$x + 1][$y]) {
            $uf_ws[$y]->unite($x, $x + 1);
        }
    }
}

$ans = $h * $w;

while ($stdin = trim(fgets(STDIN))) {
    [$r, $c] = array_map('intval', explode(' ', $stdin));
    $r--;
    $c--;
    if ($eraseds[$r][$c] === false) {
        erase($r, $c);
        continue;
    }
    [$Lx, $Rx] = $uf_ws[$c]->getLeftRights($r);
    [$Ly, $Ry] = $uf_hs[$r]->getLeftRights($c);
    // getLeftRights・getRightRightsから1つ外側を消す
    erase($Lx - 1, $c);
    erase($Rx + 1, $c);
    erase($r, $Ly - 1);
    erase($r, $Ry + 1);
}

echo $ans . PHP_EOL;



class UnionFind {
    // 根の頂点数
    private array $_root_node_sizes;
    private array $_nood_root_nodes;
    private array $_left_mosts;
    private array $_right_mosts;

    public function __construct(int $n) {
        $this->_root_node_sizes = array_fill(0, $n, 1);
        $this->_nood_root_nodes = array_fill(0, $n, -1);
        $this->_left_mosts = range(0, $n - 1);
        $this->_right_mosts = range(0, $n - 1);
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
        $this->_left_mosts[$root_x] = min($this->_left_mosts[$root_x], $this->_left_mosts[$root_y]);
        $this->_right_mosts[$root_x] = max($this->_right_mosts[$root_x], $this->_right_mosts[$root_y]);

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

    public function getLeftRights(int $node_x): array {
        return [$this->_left_mosts[$this->find($node_x)], $this->_right_mosts[$this->find($node_x)]];
    }
}


// TODO 20251101
//   GMPビットセット＋反転ミラー
//   各列・行ごとに，連続した破壊区間を UnionFind で管理 + rootは破壊区間の左端と右端（あるいは上端・下端）を持つ
//       self.L = list(range(n))
//       self.R = list(range(n))
//       eraseds = array_fill(0, h, array_fill(0, w, false)); を中心に削除下かどうかは管理
