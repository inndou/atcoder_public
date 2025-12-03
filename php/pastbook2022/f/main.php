<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $f] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$min_cost_flow = new MinCostFlow($n);
for($i = 0; $i < $m; $i++) {
    $stdin = trim(fgets(STDIN));
    [$u, $v, $c, $d] = array_map('intval', explode(' ', $stdin));
    $u--; $v--;
    $min_cost_flow->addEdge($u, $v, $c, $d);
}
echo $min_cost_flow->flow(0, $n - 1, $f)[1];



class MinCostFlow
{
    private int $_size = 0;
    private array $_graphs = [];

    public function __construct(int $n)
    {
        $this->_size = $n;
        for ($i = 0; $i < $this->_size; $i++) {
            $this->_graphs[$i] = [];
        }
    }

    /**
     * 辺の追加
     * @param int $from
     * @param int $to
     * @param int $capacity
     * @param int $cost
     * @return void
     */
    public function addEdge(int $from, int $to, int $capacity, int $cost)
    {
        $reverse_index_on_to = count($this->_graphs[$to]);
        $reverse_index_on_from = count($this->_graphs[$from]);

        // 正方向の辺
        $this->_graphs[$from][] = [$to, $capacity, $cost, $reverse_index_on_to];
        // 逆方向の辺
        $this->_graphs[$to][] = [$from, 0, -$cost, $reverse_index_on_from];
    }

    /**
     * 最小費用流を求める
     * @param int $from
     * @param int $to
     * @param int $flow_request 流したい最大流
     * @return array [$flow_max_total, $cost_total
     */
    public function flow(int $from, int $to, int $flow_request = PHP_INT_MAX): array {
        $flow_max_total = 0;
        $cost_total = 0;

        while ($flow_request > 0) {
            $costs = array_fill(0, $this->_size, PHP_INT_MAX);
            $node_prevs = array_fill(0, $this->_size, -1); // 一つ前の頂点
            $neighbor_node_prevs = array_fill(0, $this->_size, -1); // 一つ前の頂点で使った辺の添字

            $costs[$from] = 0;

            // コストに対して最短経路問題(ベルマンフォード法)
            while (true) {
                $update = false;

                for ($node = 0; $node < $this->_size; $node++) {
                    if ($costs[$node] === PHP_INT_MAX) {
                        continue;
                    }

                    foreach ($this->_graphs[$node] as $neighbor_node => $edges) {
                        [$to_2, $capacity_2, $cost_2] = $edges;

                        // 容量0
                        if ($capacity_2 <= 0) {
                            continue;
                        }

                        // コストの比較
                        if ($costs[$to_2] <= $costs[$node] + $cost_2) {
                            continue;
                        }

                        $costs[$to_2] = $costs[$node] + $cost_2;
                        $update = true;
                        $node_prevs[$to_2] = $node;
                        $neighbor_node_prevs[$to_2] = $neighbor_node;
                    }
                }

                 if ($update === false) {
                     break;
                 }
            }

            if ($costs[$to] === PHP_INT_MAX) {
                break;
            }

            // 流量の調整
            $flow_max = $flow_request;
            for ($i = $to; $i !== $from; $i = $node_prevs[$i]) { // 経路を逆にたどる
                $node_prev = $node_prevs[$i];
                $neighbor_node_prev = $neighbor_node_prevs[$i];
                $flow_max = min($flow_max, $this->_graphs[$node_prev][$neighbor_node_prev][1]);
            }

            // 残余グラフ更新
            for ($i = $to; $i !== $from; $i = $node_prevs[$i]) {
                $node_prev = $node_prevs[$i];
                $neighbor_node_prev = $neighbor_node_prevs[$i];
                [$to_2, $capacity_2, $cost_2, $reverse_index_on_to_2] = $this->_graphs[$node_prev][$neighbor_node_prev];
                // 辺の容量を減らす
                $this->_graphs[$node_prev][$neighbor_node_prev][1] -= $flow_max;
                // 辺の容量を増やす
                $this->_graphs[$to_2][$reverse_index_on_to_2][1] += $flow_max;
            }

            $flow_max_total += $flow_max;
            $cost_total += $flow_max * $costs[$to];
            $flow_request -= $flow_max;
        }

        return [$flow_max_total, $cost_total];
    }
}

//$min_cost_flow = new MinCostFlow($n);
//foreach ($graphs as $graph) {
//    $min_cost_flow->addEdge($graph[0] - 1, $graph[1] - 1, $graph[2], $graph[3]);
//}
//
//[$flow_max_total, $cost_total] = $min_cost_flow->flow(0, $n - 1 /* , 任意の上限流量 */);
//echo $cost . PHP_EOL;
