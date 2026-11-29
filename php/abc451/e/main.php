<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < $n; $i++) {
    $as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//    if($i === $n - 1) $as = [];
//    $dists[] = [...array_fill(0, $i + 1, 0), ...$as];
    for($j = $i + 1; $j < $n; $j++) {
        $dists[$i][$j] = $as[$j - $i - 1];
    }
}


$queue = new SplPriorityQueue();
$queue->setExtractFlags(SplPriorityQueue::EXTR_BOTH);
for($i = 0; $i < $n; $i++) {
    for($j = $i + 1; $j < $n; $j++) {
        $queue->insert([$i, $j], -$dists[$i][$j]);
    }
}

$uf = new UnionFind($n);
$graphs = array_fill(0, $n, []);
while($queue->isEmpty() === false) {
    ['data' => [$node_x, $node_y], 'priority' => $dist] = $queue->extract();
    if($uf->getIsUnited($node_x, $node_y) === false) {
        $uf->unite($node_x, $node_y);
        $graphs[$node_x][$node_y] = -$dist;
        $graphs[$node_y][$node_x] = -$dist;
    }
}

//print_r($graphs);

for($start_node = 0; $start_node < $n; $start_node++) {
    $dist_curs = array_fill(0, $n, -1);
    $dist_curs[$start_node] = 0;
    dfs($start_node);
}
echo 'Yes' . PHP_EOL;

function dfs($node) {
    global $graphs, $dists, $dist_curs, $start_node;
    $dist = $dist_curs[$node];

    foreach ($graphs[$node] as $neighbor_node => $neighbor_dist) {
        // 探索済み
        if($dist_curs[$neighbor_node] >= 0) {
            continue;
        }

        if(isset($dists[$start_node][$neighbor_node])) {
            $tmp = $dists[$start_node][$neighbor_node];
        } else {
            $tmp = $dists[$neighbor_node][$start_node];
        }
        if($tmp !== $dist + $neighbor_dist) {
            echo 'No' . PHP_EOL;
            exit;
        }

        $dist_curs[$neighbor_node] = $dist + $neighbor_dist;
        dfs($neighbor_node);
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

    public function getAllRootNodes(): array {
        return $this->_nood_root_nodes;
    }
}

// TODO 20260329 候補は最小全域木