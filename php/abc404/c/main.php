<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$graphs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = array_map('intval',explode(' ', $stdin));
    $a--;$b--;
    $graphs[$a][] = $b;
    $graphs[$b][] = $a;
}

$dists = array_fill(0, $n, PHP_INT_MIN);
$dists[0] = 0;

try {
    dfs(0, 0);
} catch(Exception $e) {
}

foreach ($dists as $dist) {
    if($dist === PHP_INT_MIN) {
        echo 'No' . PHP_EOL;
        exit;
    }
}

echo 'Yes' . PHP_EOL;

function dfs($node, $dist) {
    global $graphs, $dist_lefts;

    if(isset($graphs[$node]) === false || count($graphs[$node]) !== 2) {
        throw new Exception('not find');
    }

    foreach ($graphs[$node] as $neighbor_node) {
        // 探索済み
        if($dist_lefts[$neighbor_node] > 0) {
            continue;
        }
        if($dist !== 1 && $dist_lefts[$neighbor_node] === 0) { // 初回以外の0戻り
            throw new Exception('find');
        }

        $dist_lefts[$neighbor_node] = $dist + 1;
        dfs($neighbor_node, $dist_lefts[$neighbor_node]);
    }
}


// TODO 20250811 dfsの練習に最適


//if($n !== $m) {
//    echo 'No' . PHP_EOL;
//    exit;
//}
//
//$graphs = [];
//$union_find = new UnionFind($n);
//foreach($abs as $ab_values) {
//    [$a, $b] = $ab_values;
//    $a--;
//    $b--;
//    $union_find->unite($a, $b);
//    $graphs[$a][] = $b;
//    $graphs[$b][] = $a;
//}
//
//if($union_find->getRootNodeNumber() !== 1) {
//    echo 'No' . PHP_EOL;
//    exit;
//}
//
//dfs(0);
//echo 'Yes' . PHP_EOL;
//
//
//function dfs($node) {
//    global $graphs, $visited;
//
//    if(isset($visited[$node])) {
//        return;
//    }
//
//    if(count($graphs[$node]) !== 2) {
//        echo 'No' . PHP_EOL;
//        exit;
//    }
//
//    $visited[$node] = true;
//
//
//
//    foreach($graphs[$node] as $next_node) {
//        dfs($next_node);
//    }
//}
//
//
//
//
//class UnionFind {
//    // 根の頂点数
//    private array $_root_node_sizes;
//    private array $_nood_root_nodes;
//
//    public function __construct(int $n) {
//        $this->_root_node_sizes = array_fill(0, $n, 1);
//        $this->_nood_root_nodes = array_fill(0, $n, -1);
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
//
//            }
//            return $node;
//        }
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
//    public function getRootNodeNumber() {
//        $node_count = 0;
//        foreach ($this->_nood_root_nodes as $node) {
//            if ($node == -1) {
//                $node_count++;
//            }
//        }
//        return $node_count;
//    }
//}