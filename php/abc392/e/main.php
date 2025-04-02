<?php


//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$graphs = [];
while ($stdin = trim(fgets(STDIN))) {
	$graphs[] = array_map('intval', explode(' ', $stdin));
}

$united_number = 0;
$united_nodes = []; // 無駄に連結しているノード
$union_find = new UnionFind($n);
for ($i = 0; $i < $m; $i++) {
    [$x, $y] = $graphs[$i];
    if($union_find->getIsUnited($x - 1, $y - 1)) {
        $united_nodes[] = [$i, $x - 1, $y - 1, false];
        $united_number++;
        continue;
    }
    $union_find->unite($x - 1, $y - 1);
}

// 根を探す
$root_node_nodes = [];
for ($i = 0; $i < $n; $i++) {
    $root_node = $union_find->find($i);
    $root_node_nodes[$root_node][] = $i;
}

$root_node_number = count($root_node_nodes);
$root_nodes = array_keys($root_node_nodes);

$anss = [];
for($i = 0; $i < $root_node_number; $i++) {
    for($j = $i + 1; $j < $root_node_number; $j++) {
        foreach($united_nodes as $key => $values) {
            if($values[3] === true) {
                continue;
            }
            // TODO set
            // $hoge = new Ds\Set();
            // TODO どこにつないでもok
            if($values[1] === $root_nodes[$i]) {
                $anss[] = [$values[0] + 1, $values[2] + 1, $root_nodes[$j] + 1];
                $united_nodes[$key][3] = true;
                break;
            } elseif($values[2] === $root_nodes[$i]) {
                $anss[] = [$values[0] + 1, $values[1] + 1, $root_nodes[$j] + 1];
                $united_nodes[$key][3] = true;
                break;
            } elseif ($values[1] === $root_nodes[$j]) {
                $anss[] = [$values[0] + 1, $values[2] + 1, $root_nodes[$i] + 1];
                $united_nodes[$key][3] = true;
                break;
            } elseif ($values[2] === $root_nodes[$j]) {
                $anss[] = [$values[0] + 1, $values[1] + 1, $root_nodes[$i] + 1];
                $united_nodes[$key][3] = true;
                break;
            }
        }
    }
}

echo count($anss) . PHP_EOL;
foreach($anss as $ans) {
    echo implode(' ', $ans) . PHP_EOL;
}


//$root_node_pairs = [];
//for ($i = 0; $i < $root_node_number; $i++) {
//    for ($j = $i + 1; $j < $root_node_number; $j++) {
//        $root_node_1 = $root_nodes[$i];
//        $root_node_2 = $root_nodes[$j];
//        if($root_node_1 > $root_node_2) {
//            [$root_node_1, $root_node_2] = [$root_node_2, $root_node_1];
//        }
//        $root_node_pairs["{$root_node_1}:{$root_node_2}"] = true;
//    }
//}
//
//foreach ($united_nodes as $united_node_values) {
//    [$x, $y] = $united_node_values;
//    $root_node_1 = $union_find->find($x);
//    $root_node_2 = $union_find->find($y);
//    if($root_node_1 > $root_node_2) {
//        [$root_node_1, $root_node_2] = [$root_node_2, $root_node_1];
//    }
//    if(isset($root_node_pairs["{$root_node_1}:{$root_node_2}"]) === true && $root_node_pairs["{$root_node_1}:{$root_node_2}"] === true) {
//        echo ($x + 1) . ' ' . ($y + 1) . PHP_EOL;
//        $root_node_pairs["{$root_node_1}:{$root_node_2}"] = false;
//    }
//}







//
//
//$node_root_node = $union_find->getNodeRootNode();
//$root_node_number = 0;
//for($i = 0; $i < $n; $i++) {
//    if($node_root_node[$i] === -1) {
//        $root_node_number++;
//    }
//}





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

    public function getNodeRootNode(): array
    {
        return $this->_nood_root_nodes;
    }
}
