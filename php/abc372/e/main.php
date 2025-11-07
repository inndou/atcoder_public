<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = [];
$uf = new UnionFind($n);
// 1≤k≤10 TODO

for($i = 0; $i < $q; $i++) {
    $stdin = trim(fgets(STDIN));
	$queries = array_map('intval', explode(' ', $stdin));

    if($queries[0] === 1) {
        $u = $queries[1] - 1;
        $v = $queries[2] - 1;
        $uf->unite($u, $v);
    } else {
        $v = $queries[1] - 1;
        $k = $queries[2];
        $kth_member = $uf->getKthMembers($v, $k);
        if($kth_member === -1) {
            echo $kth_member . PHP_EOL;
        } else {
            echo $kth_member + 1 . PHP_EOL;
        }
    }
}



class UnionFind {
    // 根の頂点数
    private array $_root_node_sizes;
    private array $_nood_root_nodes;
    private array $_root_node_members;

    public function __construct(int $n) {
        $this->_root_node_sizes = array_fill(0, $n, 1);
        $this->_nood_root_nodes = array_fill(0, $n, -1);
        $this->_root_node_members = [];
        for ($i = 0; $i < $n; $i++) {
            $queue = new SplPriorityQueue();
            $queue->insert($i, $i);
            $this->_root_node_members[$i] = $queue;
        }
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
        while ($this->_root_node_members[$root_y]->isEmpty() === false) {
            $value = $this->_root_node_members[$root_y]->extract();
            $this->_root_node_members[$root_x]->insert($value, $value);
        }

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

    public function getKthMembers(int $node_x, int $k): int {
        $root_node_x = $this->find($node_x);
        $queue = $this->_root_node_members[$root_node_x];
        if($queue->count() < $k) {
            return -1;
        } else {
            $stacks = [];
            for($i = 0; $i < $k; $i++) {
                $value = $queue->extract();
                $stacks[] = $value;
            }
            foreach ($stacks as $stack) {
                $queue->insert($stack, $stack);
            }

            return $value;
        }
    }
}


// TODO 20251108 拡張UnionFind + ヒープで解いているが、 + top10程度の配列のmergeでもok