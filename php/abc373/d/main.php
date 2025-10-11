<?php

[$n, $m] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

// N, M を読み込み
$union_find = new WeightedUnionFind($n);

for ($i = 0; $i < $m; $i++) {
    $stdin = trim(fgets(STDIN));
	[$u, $v, $w] = array_map('intval', explode(' ', $stdin));
    $u--; $v--;
    $union_find->unite($u, $v, $w);
}

$x = array_fill(0, $n, 0);

for ($i = 0; $i < $n; $i++) {
    $x[$i] = $union_find->getPotential($i);
}
echo PHP_EOL;

// 出力
echo implode(" ", $x);

class WeightedUnionFind
{
    private array $_root_node_sizes;
    private array $_nood_root_nodes;
    private array $_node_weight_diffs;

    public function __construct(int $n) {
        $this->_root_node_sizes = array_fill(0, $n, 1);
        $this->_nood_root_nodes = array_fill(0, $n, -1);
        $this->_node_weight_diffs = array_fill(0, $n, 0); // 親基準の重み
    }

    /*
     * 根を探す
     * (経路圧縮＋ポテンシャル更新 も同時に実行)
     * @param int $node
     * @return int
     */
    public function find(int $node): int {
        // 根の場合、自身を戻す
        if ($this->_nood_root_nodes[$node] === -1) {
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
            $cum = 0;
            foreach ($nodes as $node_value) {
                // {注意} 右辺を$this->_nood_root_nodes[$node]としない(-1が入ることがある)
                $this->_nood_root_nodes[$node_value] = $node;
                $cum += $this->_node_weight_diffs[$node_value];
                $this->_node_weight_diffs[$node_value] = $cum;
            }
            return $node;
        }
    }

    /**
     * 2つの頂点を連結する
     * @param int $node_x
     * @param int $node_y
     * @param int $weight 条件: potential(y) - potential(x) = $w
     * @return bool 連結出来たかどうか
     */
    public function unite(int $node_x, int $node_y, int $weight = 0): bool
    {
        // 代表値 (木の根) を求め、同時にポテンシャルを根基準へ
        $root_x = $this->find($node_x);
        $root_y = $this->find($node_y);

        // すでに同じ集合なら、条件が満たせているかどうかだけ確認可能
        if ($root_x === $root_y) {
            // 既存構造で potential(y) - potential(x) が w に合っているかの判定等が必要ならここで可能
            return false;
        }

        $node_x_weight = $this->_node_weight_diffs[$node_x];
        $node_y_weight = $this->_node_weight_diffs[$node_y];

        if ($this->_root_node_sizes[$root_x] < $this->_root_node_sizes[$root_y]) {
            $this->_node_weight_diffs[$root_x] = ($node_y_weight - $node_x_weight) - $weight;
            [$root_x, $root_y] = [$root_y, $root_x];
        } else {
            $this->_node_weight_diffs[$root_y] = ($node_x_weight + $weight) - $node_y_weight;
        }

        $this->_nood_root_nodes[$root_x] = $root_y;
        $this->_root_node_sizes[$root_y] += $this->_root_node_sizes[$root_x];

        return true;
    }

    /**
     * 2つの頂点が連結しているかどうか
     * @param int $node_x
     * @param int $node_y
     * @return bool
     */
    public function getIsUnited(int $node_x, int $node_y): bool
    {
        $node_x = $this->find($node_x);
        $node_y = $this->find($node_y);
        return $node_x === $node_y;
    }

    /**
     * 頂点が連結している根の頂点数
     * @param int $node_x
     * @return int
     */
    public function getRootNodeSize(int $node_x): int
    {
        return $this->_root_node_sizes[$this->find($node_x)];
    }

    /**
     * 根かどうか
     * @param int $node_x
     * @return bool
     */
    public function getIsRootNode(int $node_x): bool
    {
        return $this->_nood_root_nodes[$node_x] === -1;
    }

    /**
     * 根基準の重み
     * @param int $node_x
     * @return int
     */
    public function getPotential(int $node_x): int
    {
        $this->find($node_x); // 根基準にする
        return $this->_node_weight_diffs[$node_x];
    }

    /**
     * 2点間のポテンシャル差: potential(y) - potential(x)
     * 連結でない場合は null を返す
     * @param int $node_x
     * @param int $node_y
     * @return ?int
     */
    public function getPotentialDiff(int $node_x, int $node_y): ?int
    {
        if (!$this->getIsUnited($node_x, $node_y)) {
            return null;
        }
        return $this->getPotential($node_y) - $this->getPotential($node_x);
    }
}


class WeightedUnionFind
{
    private array $_node_weight_diffs; // 親基準の重み

    public function __construct(int $n) {
        // ...
        $this->_node_weight_diffs = array_fill(0, $n, 0);
    }

    public function find(int $node): int {
        // ...

        $cum = 0;
        foreach ($nodes as $node_value) {
            // ...
            $cum += $this->_node_weight_diffs[$node_value];
            $this->_node_weight_diffs[$node_value] = $cum;
        }
        // ...
    }

    public function unite(int $node_x, int $node_y, int $weight = 0): bool {
        // ...
        $node_x_weight = $this->_node_weight_diffs[$node_x];
        $node_y_weight = $this->_node_weight_diffs[$node_y];

        if ($this->_root_node_sizes[$root_x] < $this->_root_node_sizes[$root_y]) {
            $this->_node_weight_diffs[$root_x] = ($node_y_weight - $node_x_weight) - $weight;
            [$root_x, $root_y] = [$root_y, $root_x];
        } else {
            $this->_node_weight_diffs[$root_y] = ($node_x_weight + $weight) - $node_y_weight;
        }
    }

    /**
     * 根基準の重み
     * @param int $node_x
     * @return int
     */
    public function getWeight(int $node_x): int
    {
        $this->find($node_x); // 根基準にする
        return $this->_node_weight_diffs[$node_x];
    }
}




//$graphs = [];
//$end_nums = array_fill(0, $n, 0);
//while ($stdin = trim(fgets(STDIN))) {
//	[$u, $v, $w] = array_map('intval', explode(' ', $stdin));
//	$graphs[$u - 1][$v - 1] = $w;
//    $graphs[$v - 1][$u - 1] = -$w;
//    $end_nums[$v - 1]++;
//}
//
//$dists = array_fill(0, $n, 0);
//$visiteds = array_fill(0, $n, false);
//for($i = 0; $i < $n; $i++) {
//    if($visiteds[$i] === false) {
//        $dists[$i] = 0;
//        $visiteds[$i] = true;
//        dfs($i, 0);
//    }
//}
//
//echo implode(' ', $dists) . PHP_EOL;
//
//
//function dfs(int $node, $dist) {
//    global $graphs, $useds, $dist_lefts;
//    // 再帰完了条件
//    if(isset($graphs[$node]) === false) {
//        return;
//    }
//
//    foreach($graphs[$node] as $neighbour_node => $neighbour_dist) {
//        // 探索済み
//        if($useds[$neighbour_node] === true) {
//            continue;
//        }
//        $useds[$neighbour_node] = true;
//
//        $dist_lefts[$neighbour_node] = $dist + $neighbour_dist;
//        dfs($neighbour_node, $dist_lefts[$neighbour_node]);
//    }
//}



//$union_find = new UnionFind($n);
//
//$uvws = [];
//$uvs = [];
//while ($stdin = trim(fgets(STDIN))) {
//	[$u, $v, $w] = array_map('intval', explode(' ', $stdin));
//	$union_find->unite($u - 1, $v - 1);
//	$uvws[$u - 1][$v - 1] = $w;
//}
//
//$node_root_nodes = $union_find->getNodeRootNodes();
//$root_nodes = array_unique($node_root_nodes);
//
//$anss = [];
//foreach ($root_nodes as $root_node) {
//	if($root_node === -1) {
//		continue;
//	}
//
//	$start_node = $root_node;
//
//	$anss[$start_node] = 0;
//	countHouse($start_node, 0);
//}
//
//function hoge($node_pre, $weight_pre) {
//	global $uvws, $anss;
//	// 再帰完了条件
//	if(isset($uvws[$node_pre]) === false) {
//		return;
//	}
//
//	foreach ($uvws[$node_pre] as $v => $w) {
//		$anss[$v] = $weight_pre + $w;
//		countHouse($v, $weight_pre + $w);
//	}
//}
//
//ksort($anss, SORT_NUMERIC);
//
//for($i = 0; $i < $n; $i++) {
//
//}
//
//echo implode(' ', $anss) . PHP_EOL;
//
//
//
//
//
//
//
//
//
//
//
//class UnionFind {
//	// 根の頂点数
//	private array $_root_node_sizes;
//	private array $_nood_root_nodes;
//
//	public function __construct(int $n) {
//		$this->_root_node_sizes = array_fill(0, $n, 1);
//		$this->_nood_root_nodes = array_fill(0, $n, -1);
//	}
//
//	/*
//	 * 根を探す
//	 * (経路圧縮も同時に実行)
//	 * @param int $node
//	 * @return int
//	 */
//	public function find(int $node): int {
//		// 根の場合、自身を戻す
//		if ($this->_nood_root_nodes[$node] == -1) {
//			return $node;
//		} else { // 根でない場合
//			$nodes = [];
//			// 親ノードを順繰り根に向かって進む
//			while ($this->_nood_root_nodes[$node] >= 0) {
//				$nodes[] = $node;
//				$node = $this->_nood_root_nodes[$node];
//			}
//			// 順繰り進んだすべてのノードの根を変更
//			foreach ($nodes as $node_value) {
//				$this->_nood_root_nodes[$node_value] = $node;
//			}
//			return $node;
//		}
//	}
//
//	/**
//	 * 2つの頂点を連結する
//	 * @param int $node_x
//	 * @param int $node_y
//	 * @return bool 連結出来たかどうか
//	 */
//	public function unite(int $node_x, int $node_y): bool {
//		// 代表値 (木の根) を求める
//		$root_x = $this->find($node_x);
//		$root_y = $this->find($node_y);
//
//		// すでに同じ集合に属するときは何もしない
//		if ($root_x === $root_y) {
//			return false;
//		}
//
//		// 根の頂点数が多きいものに小さいものを連結
//		if ($this->_root_node_sizes[$root_x] < $this->_root_node_sizes[$root_y]) {
//			[$root_x, $root_y] = [$root_y, $root_x];
//		}
//		$this->_nood_root_nodes[$root_y] = $root_x;
//		$this->_root_node_sizes[$root_x] += $this->_root_node_sizes[$root_y];
//
//		return true;
//	}
//
//	/**
//	 * 2つの頂点が連結しているかどうか
//	 * @param int $node_x
//	 * @param int $node_y
//	 * @return bool
//	 */
//	public function getIsUnited(int $node_x, int $node_y): bool {
//		$node_x = $this->find($node_x);
//		$node_y = $this->find($node_y);
//		return $node_x == $node_y;
//	}
//
//	/**
//	 * 頂点が連結している根の頂点数
//	 * @param int $node_x
//	 * @return int
//	 */
//	public function getRootNodeSize(int $node_x): int {
//		return $this->_root_node_sizes[$this->find($node_x)];
//	}
//
//	public function getNodeRootNodes(): array {
//		return $this->_nood_root_nodes;
//	}
//}