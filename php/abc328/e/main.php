<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $k] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$edges = [];
while ($stdin = trim(fgets(STDIN))) {
	[$u, $v, $w] = explode(' ', $stdin);
    $u--; $v--;
    $edges[] = [$u, $v, $w];
}

ini_set('memory_limit', '1500M');

$combinations = [];
generateAllCombinations($combinations, range(0, $m - 1), $n - 1);

// 最小全域木かどうか
$ans = PHP_INT_MAX;
foreach ($combinations as $combination_values) {
    $w_sum = 0;
    foreach ($combination_values as $combination) {
        [$u, $v, $w] = $edges[$combination];
    }
    $uf = new UnionFind($n);
    foreach ($combination_values as $combination) {
        [$u, $v, $w] = $edges[$combination];
        if ($uf->getIsUnited($u, $v) === true) {
            continue 2;
        } else {
            $uf->unite($u, $v);
            $w_sum += $w;
        }
    }
    $ans = min($ans, $w_sum % $k);
}
echo $ans . PHP_EOL;

function generateAllCombinations(array &$combinations, $array, int $k, int $start = 0, array $prefix_values = [], $depth = 0) {
    $array_length = count($array);
    // 再帰完了条件
    if ($k === 0) {
        /*
         * 高速化のために
         * $combinations[] = $prefix_values
         * ではなくarray_sliceの使用
         */
        $combinations[] = array_slice($prefix_values, 0, $depth);
        return;
    }

    for ($i = $start; $i < $array_length - ($k - 1); $i++) { // $kが増えるごとループ長さは増えている
        $value = $array[$i]; // 1値選択
        $prefix_values[] = $value; // 接頭値
        generateAllCombinations($combinations, $array, $k - 1, $i + 1, $prefix_values, $depth + 1);
        array_pop($prefix_values);
    }
    /*
     * 高速化のために
     * $combinations = array_merge($combinations, $all_combinations);
     * や
     * foreach ($all_combinations as $combination) {
     *     $combinations[] = $combination;
     * }
     * ではなく外部から渡した$combinationsで一元化
     */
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



//$keys = array_keys($edges);
//$comb = new Combination();
//$combinations = $comb->getCombinationPattern($m, $n - 1);
////$combinations = generateAllCombinationsFast($keys, $n - 1);
//$ans = PHP_INT_MAX;
//foreach($combinations as $keys) {
//    $counts = [];
//    foreach($keys as $key) {
//        [$u, $v, $w] = $edges[$key];
//        $counts[$u] = true;
//        $counts[$v] = true;
//    }
//    if(count($counts) !== $n) {
//        continue;
//    }
//
//    $sum = 0;
//    $union_find = new UnionFind($n);
//    foreach($keys as $key) {
//        [$u, $v, $w] = $edges[$key];
//        if($union_find->unite($u, $v) === false) { // 単純でない
//            continue 2;
//        };
//
//        $sum += $w;
//    }
//
//    $ans = min($ans, $sum % $k);
//};
//
//echo $ans . PHP_EOL;
//
//
//
//
//
//function combinationsGosper(array $keys, int $k): Generator {
//    $n = count($keys);
//    if ($k < 0 || $k > $n) return;
//    $comb = (1 << $k) - 1;
//    $limit = 1 << $n;
//
//    while ($comb < $limit) {
//        $res = [];
//        for ($i = 0, $m = $comb; $m; $i++, $m >>= 1) {
//            if ($m & 1) $res[] = $keys[$i];
//        }
//        yield $res;
//
//        // 次の k-bit 組合せ
//        $c = $comb & -$comb;
//        $r = $comb + $c;
//        $comb = ((($r ^ $comb) >> 2) / $c) | $r;
//    }
//}
//
//function generateAllCombinationsFast(array $keys, int $k): array {
//    $n = count($keys);
//    if ($k < 0 || $k > $n) return [];
//
//    $res = [];
//    $buf = [];
//
//    $dfs = function (int $start, int $need) use ($n, $keys, &$res, &$buf, &$dfs) {
//        if ($need === 0) {
//            $res[] = $buf;
//            return;
//        }
//        for ($i = $start; $i <= $n - $need; $i++) {
//            $buf[] = $keys[$i];     // 追加
//            $dfs($i + 1, $need - 1);
//            array_pop($buf);
//        }
//    };
//
//    $dfs(0, $k);
//    return $res;
//}
//
//
//function generateAllCombinations(array &$keys, int $k, int $start = 0, array $key_prefixes = []): array {
//    $key_length = count($keys);
//
//    // 再帰完了条件
//    if ($k === 0) {
//        return [$key_prefixes];
//    }
//
//    $combinations = [];
//    for ($i = $start; $i < $key_length - ($k - 1); $i++) { // $kが増えるごとループ長さは増えている
//        $key = $keys[$i]; // 1文字選択
//        $key_prefixe_keys = array_merge($key_prefixes, [$key]); // 接頭語
//
//        $all_combinations = generateAllCombinations($keys, $k - 1, $i + 1, $key_prefixe_keys);
//        $combinations = array_merge($combinations, $all_combinations);
//    }
//    return $combinations;
//}
//
//class UnionFind {
//    // 根の頂点数
//    private array $_root_node_sizes = [];
//    private array $_nood_root_nodes = [];
//
//    public function __construct(int $n) {
////        $this->_root_node_sizes = array_fill(0, $n, 1);
////        $this->_nood_root_nodes = array_fill(0, $n, -1);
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
//        $this->_nood_root_nodes[$node] ??= -1;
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
//        $this->_root_node_sizes[$root_x] ??= 1;
//        $this->_root_node_sizes[$root_y] ??= 1;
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
//    /**
//     * 根かどうか
//     * @param int $node_x
//     * @return bool
//     */
//    public function getIsRootNode(int $node_x): bool {
//        if($this->_nood_root_nodes[$node_x] === -1) {
//            return true;
//        }
//        return false;
//    }
//}
//
//class Combination
//{
//    private $ptn = [];
//
//    public function getCombinationPattern($n, $m)
//    {
//        if ($m === 0) return [];
//        $this->ptn = [];
//        $nm = $n - $m;
//        $arr = [];
//        $this->dfs(0, $n, $arr, $m);
//        return $this->ptn;
//    }
//
//    private function dfs($s, $e, &$arr, $x)
//    {
//        if ($x === 0) {
//            $this->ptn[] = $arr;
//            return;
//        }
//        $ex = $e - $x;
//        for ($i = $s; $i <= $ex; ++$i) {
//            $arr2 = $arr;
//            $arr2[] = $i;
//            $this->dfs($i + 1, $e, $arr2, $x - 1);
//        }
//    }
//}



// TODO 20250830 28C7 = 1184040 の組合せ(generateCom)が全域木になっているかで ok
//N ^(N -2)
//cf. UnionFind
// unite, getIsUnitedの1つか
// アイデア、stream
// アイデア、union findの初期化の修正(毎回コンストラクタで作成しない) // TODO x TLE
/**
 * $counts = [];
 * foreach($keys as $key) {
 * [$u, $v, $w] = $edges[$key];
 * $counts[$u] = true;
 * $counts[$v] = true;
 * }
 * if(count($counts) !== $n) {
 * continue;
 * }
 * の部分の足きりを追加して何とか通ったが、かなり不十分(理論上もあまり意味ないはず)
 */
// TODO 20251220 generateAllCombinationsの高速化で足きりなしでもok

