<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$union_find = new UnionFind($n);
for($i = 0; $i < $m; $i++) {
    $union_find->unite($as[$i] - 1, $bs[$i] - 1);
}

$maps = [];
for($i = 0; $i < $m; $i++) {
    $root = $union_find->find($as[$i] - 1);
    $maps[$root][$as[$i] - 1][] = $bs[$i] - 1;
    $maps[$root][$bs[$i] - 1][] = $as[$i] - 1;
}

foreach($maps as $root => $map_values) {
    $dists = array_fill(0, $n, -1);
    $dists[0] = 0;
    $queue = new SplQueue();
    foreach($map_values as $key => $values) {
        $queue->enqueue($key);
        break;
    }

    while ($queue->isEmpty() === false) {
        $node = $queue->dequeue();
        $dist = $dists[$node];

        foreach ($map_values[$node] as $neighbor_node) {
            // 探索済み
            if($dists[$neighbor_node] > 0) {
                if($dists[$neighbor_node] % 2 === ($dist + 1) % 2) {
                    continue;
                }
                echo 'No' . PHP_EOL;
                exit;
            }

            $dists[$neighbor_node] = $dist + 1;
            $queue->enqueue($neighbor_node);
        }

    }
}

echo 'Yes' . PHP_EOL;




class UnionFind {
    private array $_node_root_nodes = [];
    private array $_root_node_sizes = [];



    public function __construct(int $n) {
        $this->_node_root_nodes = array_fill(0, $n, -1);
        $this->_root_node_sizes = array_fill(0, $n, 1);
    }



    public function find(int $node) {
        if($this->_node_root_nodes[$node] === -1) {
            return $node;
        }

        $nodes = [];
        while ($this->_node_root_nodes[$node] !== -1) {
            $nodes[] = $node;
            $node = $this->_node_root_nodes[$node];
        }

        for($i = 0; $i < count($nodes); $i++) {
            $this->_node_root_nodes[$nodes[$i]] = $node;
        }
        return $node;
    }


    public function unite(int $node_x, int $node_y): bool {
        $root_node_x = $this->find($node_x);
        $root_node_y = $this->find($node_y);

        // すでに同じノード
        if($root_node_x === $root_node_y) {
            return false;
        }

        // サイズの比較(x が 必ず大きくする)
        if($this->_root_node_sizes[$root_node_x] < $this->_root_node_sizes[$root_node_y]) {
            [$root_node_x, $root_node_y] = [$root_node_y, $root_node_x];
        }

        $this->_node_root_nodes[$root_node_y] = $root_node_x;
        $this->_root_node_sizes[$root_node_x] += $this->_root_node_sizes[$root_node_y];

        return true;
    }
}



