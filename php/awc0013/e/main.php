<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max_flow = new MaxFlow($n + $m + 2);
for($i = 0; $i < $n; $i++) {
    $max_flow->addEdge($n + $m, $i, 1);
}
print_r($max_flow->getGraphs());
for($i = $n; $i < $n + $m; $i++) {
    $max_flow->addEdge($i, $n + $m + 1, 1);
}

for($i = 0; $i < $n; $i++) {
    $kcs = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $cs = array_map(fn($x) => $x - 1, array_slice($kcs, 1));
    foreach($cs as $c) {
        $max_flow->addEdge($i, $n + $c, 1);
    }
}

$ans = $max_flow->flow($n + $m, $n + $m + 1);
echo $ans . PHP_EOL;





class MaxFlow
{
    private int $_node_size = 0;
    private array $_visiteds = [];
    private array $_graphs = [];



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
        while (true) {
            // 訪問の初期化
            $this->_visiteds = array_fill(0, $this->_node_size , false);
            // 残余グラフの容量0の辺を通らないパスを見つけ、流量を返す
            $flow_max = $this->dfs($from, $target, PHP_INT_MAX);

            if ($flow_max === 0){
                break;
            }
            $flow_max_total += $flow_max;
        }
        return $flow_max_total;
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

        foreach ($this->_graphs[$from] as $reverse_index_on_from => $edges) {
            [$to, $capacity, $reverse_index_on_to] = $edges;

            // 探索済み
            if ($this->_visiteds[$to] === true) {
                continue;
            }

            // 容量0
            if ($capacity === 0) {
                continue;
            }

           $this->_visiteds[$from] = true;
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

    /**
     * @return array
     */
    public function getGraphs(): array {
        return $this->_graphs;
    }
}
