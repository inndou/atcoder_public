<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$ys = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$zs = array_map('intval', explode(' ', trim(fgets(STDIN))));

$graphs = [];
$union_find = new UnionFind($n);
while ($stdin = trim(fgets(STDIN))) {
	[$x, $y, $z] = array_map('intval', explode(' ', $stdin));
    $x--;
    $y--;
    $graphs[$x][$y] = $z;
    $graphs[$y][$x] = $z;
    $union_find->unite($x, $y);
}

$root_nodes = $union_find->getRootNodes();
foreach ($root_nodes as $root_node) {
    $root_node_size = $union_find->getRootNodeSize($root_node);

    $visiteds = array_fill(0, $n, false);
    $routes = [];
    dfs($root_node, 0, $visiteds, $routes, $root_node_size);
}

for($i = 0; $i < $n; $i++) {
    if(isset($routes[$i]) === false) {
        echo -1 . PHP_EOL;
        exit;
    }
}

echo implode(PHP_EOL, $routes) . PHP_EOL;


function dfs($node, $dist, &$visiteds, &$routes, $root_node_size) {
    global $graphs;

    // 再帰完了条件
    // TODO

    foreach ($graphs[$node] as $neighbor_node => $neighbor_dist) {
        // 探索済み
        if($visiteds[$neighbor_node] === true) {
            continue;
        }
        $visiteds[$neighbor_node] = true;
        $tmp = $dist ^ $neighbor_dist;
        $routes[$neighbor_node] = $tmp;
        dfs($neighbor_node, $tmp, $visiteds, $routes, $root_node_size);
        $visiteds[$neighbor_node] = false;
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

    public function getRootNodes(): array {
        $root_nodes = [];
        foreach ($this->_nood_root_nodes as $key => $value) {
            if ($value === -1) {
                $root_nodes[] = $key;
            }
        }
        return $root_nodes;
    }
}