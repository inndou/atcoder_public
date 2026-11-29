<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$n, $m] = fscanf(STDIN, "%d %d");

    $graphs = array_fill(0, $n, []);
    $union_find = new UnionFind($n);
    $has_close = false;
    for($j = 0; $j < $m; $j++) {
        [$a, $b] = fscanf(STDIN, "%d %d");
        $a--;
        $b--;
        $graphs[$a][] = $b;
        $graphs[$b][] = $a;

        if($union_find->getIsUnited($a, $b) === true) {
            // 閉路あり
            $has_close = true;
        }
        $union_find->unite($a, $b);
    }

    if($has_close === false) {
        echo '-1' . PHP_EOL;
        continue;
    }

    $dists = array_fill(0, $n, -1);
    $dists[0] = 0;
    $routes = [0];
    $has_answer = false;
    try {
        dfs(0, $routes);
    } catch (Exception $e) {
        $has_answer = true;
    } finally {
        if($has_answer === false) {
            echo '-1' . PHP_EOL;
        }
    }
}

function dfs($node, &$routes) {
    global $graphs, $dists;

    $dist = $dists[$node];

    foreach ($graphs[$node] as $neighbor_node) {
        $neighbor_dist = $dists[$neighbor_node];

        // 探索済み
        if($neighbor_dist >= 0) {
            if(abs($neighbor_dist - $dist) % 2 === 0) {
                $k = abs($dist - $neighbor_node) + 1;
                if($k >= 3) {
                    $routes = array_map(fn($x) => $x + 1, $routes);
                    echo $k . PHP_EOL;
                    echo implode(' ', array_slice($routes, -$k - 1)) . PHP_EOL;
                    throw new Exception('break');
                }

            }
            continue;
        }

        $dists[$neighbor_node] = $dist + 1;
        $routes[] = $neighbor_node;
        dfs($neighbor_node, $routes);
        array_pop($routes);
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
