<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $q] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$edges = [];
$outputs = [];
for($i = 0; $i < $n; $i++){
    [$x, $r] = fscanf(STDIN, "%d %d");
    $xrs[] = [$x, $r];
    $edges[$i] = [$x + $r, $x - $r];
    $outputs[] = $x + $r;
    $outputs[] = $x - $r;
}

$outputs = array_values(array_unique($outputs));
$output_flips = array_flip($outputs);
$output_num = count($output_flips);

$bipartile_matching = new BipartiteMatching(count($edges), count($outputs));
foreach ($edges as $input_node => [$output_node0, $output_node1]) {
    $bipartile_matching->addEdge($input_node, $output_flips[$output_node0]);
    $bipartile_matching->addEdge($input_node, $output_flips[$output_node1]);
}
echo $bipartile_matching->match() . PHP_EOL;

class BipartiteMatching
{
    private array $_graphs = [];
    private array $_levels = [];
    private array $_nexts = [];
    private int $_left_node_size = 0;
    private int $_right_node_size = 0;
    private array $_left_node_pairs = [];
    private array $_right_node_pairs = [];


    public function __construct(int $n_left, int $n_right) {
        $this->_left_node_size = $n_left;
        $this->_right_node_size = $n_right;
        $this->_graphs = array_fill(0, $n_left, []);
        $this->_left_node_pairs = array_fill(0, $this->_left_node_size, -1);
        $this->_right_node_pairs = array_fill(0, $this->_right_node_size, -1);
    }

    /**
     * 辺の追加
     * @param int $left_node
     * @param int $right_node
     * @return void
     */
    public function addEdge(int $left_node, int $right_node): void {
        $this->_graphs[$left_node][] = $right_node;
    }

    /**
     * 最大マッチングを求める
     * @return int
     */
    public function match(): int
    {
        $matching_max_total = 0;

        while ($this->bfs()) {
            $this->_nexts = array_fill(0, $this->_left_node_size, 0);

            for ($i = 0; $i < $this->_left_node_size; $i++) {
                if ($this->_left_node_pairs[$i] === -1) {
                    if ($this->dfs($i)) {
                        $matching_max_total++;
                    }
                }
            }
        }

        return $matching_max_total;
    }

    /**
     * レベルグラフ作成
     * @return bool 増加路が存在するか
     */
    private function bfs(): bool {
        $queue = new SplQueue();
        $this->_levels = array_fill(0, $this->_left_node_size, PHP_INT_MAX);

        for ($left_node = 0; $left_node < $this->_left_node_size; $left_node++) {
            if ($this->_left_node_pairs[$left_node] === -1) {
                $this->_levels[$left_node] = 0;
                $queue->enqueue($left_node);
            }
        }

        $is_augmenting_path_found = false;
        while ($queue->isEmpty() === false) {
            $left_node = $queue->dequeue();

            foreach ($this->_graphs[$left_node] as $right_node) {
                $right_node_pair = $this->_right_node_pairs[$right_node];

                // マッチなし
                if ($right_node_pair === -1) {
                    $is_augmenting_path_found = true;
                    continue;
                }

                if ($this->_levels[$right_node_pair] === PHP_INT_MAX) {
                    $this->_levels[$right_node_pair] = $this->_levels[$left_node] + 1;
                    $queue->enqueue($right_node_pair);
                }
            }
        }

        return $is_augmenting_path_found;
    }

    /**
     * DFSで増加路を探して1本見つけたらマッチを更新する
     * @param int $left_node
     * @return bool
     */
    private function dfs(int $left_node): bool {
        for ($i = $this->_nexts[$left_node]; $i < count($this->_graphs[$left_node]); $i++) {
            $this->_nexts[$left_node] = $i + 1;

            $right_node = $this->_graphs[$left_node][$i];
            $right_node_pair = $this->_right_node_pairs[$right_node];

            // マッチなし
            if ($right_node_pair === -1) {
                $this->_left_node_pairs[$left_node] = $right_node;
                $this->_right_node_pairs[$right_node] = $left_node;
                return true;
            }

            if ($this->_levels[$right_node_pair] === $this->_levels[$left_node] + 1) {
                if ($this->dfs($right_node_pair)) {
                    $this->_left_node_pairs[$left_node] = $right_node;
                    $this->_right_node_pairs[$right_node] = $left_node;
                    return true;
                }
            }
        }
        $this->_levels[$left_node] = PHP_INT_MAX;
        return false;
    }

    /**
     * @return array
     */
    public function getPairsLeft(): array
    {
        return $this->_left_node_pairs;
    }
}



/* --------------------
   使用例（入力形式は適宜合わせてください）
-------------------- */

// 例: 左nL, 右nR, 辺m
// [$nL, $nR, $m] = array_map('intval', explode(' ', trim(fgets(STDIN))));
// $hk = new HopcroftKarp($nL, $nR);
// for ($i = 0; $i < $m; $i++) {
//     [$u, $v] = array_map('intval', explode(' ', trim(fgets(STDIN))));
//     $u--; $v--;                  // 1-indexedなら0-indexedへ
//     $hk->addEdge($u, $v);
// }
// echo $hk->matchingMax() . PHP_EOL;


// TODO ディニック法
//$max_flow = new MaxFlow(count($edges) + count($outputs) + 2);
//
//foreach ($edges as $input_node => [$output_node0, $output_node1]) {
//    $max_flow->addEdge(count($edges) + count($outputs), $input_node, 1); // 入力
//    $max_flow->addEdge($input_node, $output_flips[$output_node0] + count($edges), 1);
//    $max_flow->addEdge($input_node, $output_flips[$output_node1] + count($edges), 1);
//}
//
//foreach ($outputs as $output_node) {
//    $max_flow->addEdge($output_flips[$output_node] + count($edges), count($edges) + count($outputs) + 1, 1);
//}
//
//echo $max_flow->flow(count($edges) + count($outputs), count($edges) + count($outputs) + 1) . PHP_EOL;


class MaxFlow
{
    private int $_node_size = 0;
    private array $_levels = [];
    private array $_graphs = [];
    private array $_nexts  = [];



    public function __construct(int $n) {
        $this->_node_size = $n;
        $this->_graphs = array_fill(0, $n, []);
    }




    /**
     * 辺の追加
      * @param int $from
      * @param int $to
      * @param int $capacity 最大流量
      * @return void
      */
     public function addEdge(int $from, int $to, int $capacity) {
         // 入力時には最大流量だが、実行時には残余グラフの容量として扱う
         // 入力時には$from, $toだが、実行時には同じとして扱う
         // 入力時のグラフのサイズが、逆辺のインデックスとなる
         $reverse_index_on_to = count($this->_graphs[$to]);
         $reverse_index_on_from = count($this->_graphs[$from]);

         // 正方向の辺
         $this->_graphs[$from][] = [$to, $capacity, $reverse_index_on_to]; // 辺の終点、容量、逆辺のインデックス
         // 逆方向の辺
         $this->_graphs[$to][] = [$from, 0, $reverse_index_on_from]; // 辺の終点、容量、逆辺のインデックス
    }



    /**
     * 最大流を求める
     * @param int $from
     * @param int $target
     * @return int
     */
    public function flow(int $from, int $target): int {
        $flow_max_total = 0;
        while ($this->bfs($from, $target)) {
            $this->_nexts = array_fill(0, $this->_node_size, 0);
            while(true) {
                // 残余グラフの容量0の辺を通らないパスを見つけ、流量を返す
                $flow_max = $this->dfs($from, $target, PHP_INT_MAX);

                if ($flow_max === 0) {
                    break;
                }
                $flow_max_total += $flow_max;
            }
        }
        return $flow_max_total;
    }

    /**
     * レベルグラフの作成
     * (開始点から1本で到達できるノード1・2本で...)
     * @param int $from
     * @param int $target
     * @return bool
     */
    private function bfs(int $from, int $target): bool {

        $queue = new SplQueue();
        $queue->enqueue($from);
        $this->_levels = array_fill(0, $this->_node_size, -1);
        $this->_levels[$from] = 0;

        while ($queue->isEmpty() === false) {
            $from_cur = $queue->dequeue();

            foreach ($this->_graphs[$from_cur] as [$to, $capacity]) {

                // レベルグラフ作成済み
                if ($this->_levels[$to] !== -1) {
                    continue;
                }

                // 容量0
                if ($capacity === 0) {
                    continue;
                }

                $this->_levels[$to] = $this->_levels[$from_cur] + 1;
                $queue->enqueue($to);
            }
        }
        return $this->_levels[$target] !== -1;
    }

    /**
     * 残余グラフの容量0の辺を通らないパスを見つけ、流量を返す
     * @param int $from
     * @param int $target
     * @param int $flow
     * @return int
     */
    private function dfs(int $from, int $target, int $flow): int {
        // 再帰完了条件
        if ($from == $target) {
            return $flow;
        }

        $graph_from_num = count($this->_graphs[$from]);
        for ($reverse_index_on_from = $this->_nexts[$from]; $reverse_index_on_from < $graph_from_num; $reverse_index_on_from++) {
            $this->_nexts[$from] = $reverse_index_on_from + 1;
            [$to, $capacity, $reverse_index_on_to] = $this->_graphs[$from][$reverse_index_on_from];

            // 容量0
            if ($capacity === 0) {
                continue;
            }

            // レベルグラフが+1になる方向のみに進める
            if ($this->_levels[$from] + 1 !== $this->_levels[$to]) {
                continue;
            }

            $flow_max = $this->dfs($to, $target, min($flow, $capacity));

            if ($flow_max >= 1) {
                // 辺の容量を減らす
                $this->_graphs[$from][$reverse_index_on_from][1] -= $flow_max;
                // 逆辺の容量を増やす
                $this->_graphs[$to][$reverse_index_on_to][1] += $flow_max;
                return $flow_max;
            }
        }

        // パスがない場合
        return 0;
    }
}





// TODO 座圧が必要(並び替えは必要なし)
//   - 入力のnodeは同一の値を区別して、出力のノードは同一の値を区別しない(併せる)
// TODO phpでネットワークフロー/二部マッチングの場合、TLEとなる








