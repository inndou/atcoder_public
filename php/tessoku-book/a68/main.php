<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$graphs = [];
while ($stdin = trim(fgets(STDIN))) {
	$graphs[] = array_map('intval', explode(' ', $stdin));
}

$maximum_flow = new MaxFlow($n);
foreach ($graphs as $edges) {
    $maximum_flow->addEdge($edges[0] - 1, $edges[1] - 1, $edges[2]);
}
echo $maximum_flow->flow(0, $n - 1) . PHP_EOL;
class MaxFlow
{
    private int $_size = 0;
    private array $_levels = []; // 各頂点のレベル
    private array $_graphs = [];
    private array $_nexts  = [];



    public function __construct(int $n) {
        $this->_size = $n;
        for ($i = 0; $i < $this->_size; $i++) {
            $this->_graphs[$i] = [];
        }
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
            $this->_nexts = array_fill(0, $this->_size, 0);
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
        $this->_levels = array_fill(0, $this->_size, -1);
        $this->_levels[$from] = 0;

        while ($queue->isEmpty() === false) {
            $from_cur = $queue->dequeue();

            foreach ($this->_graphs[$from_cur] as $edges) {
                [$to, $capacity] = $edges;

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

        for ($reverse_index_on_from = $this->_nexts[$from]; $reverse_index_on_from < count($this->_graphs[$from]); $reverse_index_on_from++) {
            $this->_nexts[$from] = $reverse_index_on_from;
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


////[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
////$as = explode(' ', trim(fgets(STDIN)));
//$graphs = [];
//while ($stdin = trim(fgets(STDIN))) {
//    $graphs[] = array_map('intval', explode(' ', $stdin));
//}
//
//
//$maximum_flow = new MaximumFlow($n);
//foreach ($graphs as $graph) {
//	$maximum_flow->addEdge($graph[0] - 1, $graph[1] - 1, $graph[2]);
//}
//$maxFlow = $maximum_flow->flowMax(0, $n - 1);
//echo $maxFlow . PHP_EOL;
//
//
//class MaximumFlow
//{
//	public int $_size = 0;
//	public array $_visiteds = [];
//	public array $_graphs = [];
//
//
//
//	public function __construct(int $n) {
//		$this->_size = $n;
//		for ($i = 0; $i < $this->_size; $i++) {
//			$this->_graphs[$i] = [];
//		}
//	}
//
//
//
//	/**
//	 * 辺の追加
//	 * @param int $from
//	 * @param int $to
//	 * @param int $flow_max 最大流量
//	 * @return void
//	 */
//	public function addEdge(int $from, int $to, int $flow_max) {
//		// 入力時には最大流量だが、実行時には残余グラフの容量として扱う
//		// 正方向の辺
//		$this->_graphs[$from][] = [$to, $flow_max, count($this->_graphs[$to])]; // 辺の終点、容量、逆辺のインデックス
//		// 逆方向の辺
//		$this->_graphs[$to][] = [$from, 0, count($this->_graphs[$from]) - 1]; // 辺の終点、容量、逆辺のインデックス
//	}
//
//	/**
//	 * 最大流を求める
//	 * @param int $from
//	 * @param int $to
//	 * @return int
//	 */
//	public function flowMax(int $from, int $to): int {
//		$flow_total = 0;
//		while (true) {
//			// 訪問の初期化
//			$this->_visiteds = array_fill(0, $this->_size, false);
//			// 残余グラフの容量0の辺を通らないパスを見つけ、流量を返す
//			$flow = $this->dfs($from, $to, PHP_INT_MAX);
//
//			if ($flow == 0){
//				break;
//			}
//			$flow_total += $flow;
//		}
//		return $flow_total;
//	}
//
//	/**
//	 * 残余グラフの容量0の辺を通らないパスを見つけ、流量を返す
//	 * @param int $pos
//	 * @param int $target_pos
//	 * @param int $flow_pre
//	 * @return int
//	 */
//	private function dfs(int $pos, int $target_pos, int $flow_pre): int {
//		// 再帰完了条件
//		if ($pos == $target_pos) {
//			return $flow_pre;
//		}
//
//		foreach ($this->_graphs[$pos] as $key => $edges) {
//			// 探索済み
//			if ($this->_visiteds[$edges[0]]) {
//				continue;
//			}
//            $this->_visiteds[$pos] = true;
//
//
//            // 容量0
//			if ($edges[1] == 0) {
//				continue;
//			}
//
//			$flow_cur = $this->dfs($edges[0], $target_pos, min($flow_pre, $edges[1]));
//
//			if ($flow_cur >= 1) {
//				// 辺の容量を減らす
//				$this->_graphs[$pos][$key][1] -= $flow_cur;
//				// 逆辺の容量を増やす
//				$this->_graphs[$edges[0]][$edges[2]][1] += $flow_cur;
//				return $flow_cur;
//			}
//		}
//
//		// パスがない場合
//		return 0;
//	}
//}
