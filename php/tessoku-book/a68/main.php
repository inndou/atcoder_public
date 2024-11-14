<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$graphs = [];
while ($stdin = trim(fgets(STDIN))) {
	$graphs[] = array_map('intval', explode(' ', $stdin));
}

$maximum_flow = new MaximumFlow($n);
foreach ($graphs as $graph) {
	$maximum_flow->addEdge($graph[0], $graph[1], $graph[2]);
}
$maxFlow = $maximum_flow->flowMax(1, $n);
echo $maxFlow . PHP_EOL;


class MaximumFlow
{
	public int $_size = 0;
	public array $_visiteds = [];
	public array $_graphs = [];



	public function __construct(int $n) {
		$this->_size = $n;
		for ($i = 0; $i <= $this->_size; $i++) {
			$this->_graphs[$i] = [];
		}
	}



	/**
	 * 辺の追加
	 * @param int $from
	 * @param int $to
	 * @param int $flow_max 最大流量
	 * @return void
	 */
	public function addEdge(int $from, int $to, int $flow_max) {
		// 入力時には最大流量だが、実行時には残余グラフの容量として扱う
		// 正方向の辺
		$this->_graphs[$from][] = [$to, $flow_max, count($this->_graphs[$to])]; // 辺の終点、容量、逆辺のインデックス
		// 逆方向の辺
		$this->_graphs[$to][] = [$from, 0, count($this->_graphs[$from])]; // 辺の終点、容量、逆辺のインデックス
	}

	/**
	 * 最大流を求める
	 * @param int $from
	 * @param int $to
	 * @return int
	 */
	public function flowMax(int $from, int $to): int {
		$flow_total = 0;
		while (true) {
			// 訪問の初期化
			$this->_visiteds = array_fill(0, $this->_size + 1, false);
			// 残余グラフの容量0の辺を通らないパスを見つけ、流量を返す
			$flow = $this->dfs($from, $to, PHP_INT_MAX);

			if ($flow == 0){
				break;
			}
			$flow_total += $flow;
		}
		return $flow_total;
	}

	/**
	 * 残余グラフの容量0の辺を通らないパスを見つけ、流量を返す
	 * @param int $pos
	 * @param int $target_pos
	 * @param int $flow_pre
	 * @return int
	 */
	private function dfs(int $pos, int $target_pos, int $flow_pre): int {
		// 再帰完了条件
		if ($pos == $target_pos) {
			return $flow_pre;
		}

		$this->_visiteds[$pos] = true;

		foreach ($this->_graphs[$pos] as $key => $edges) {
			// 探索済み
			if (isset($this->_visiteds[$edges[0]]) === true && $this->_visiteds[$edges[0]]) {
				continue;
			}

			// 容量0
			if ($edges[1] == 0) {
				continue;
			}

			$flow_cur = $this->dfs($edges[0], $target_pos, min($flow_pre, $edges[1]));

			if ($flow_cur >= 1) {
				// 辺の容量を減らす
				$this->_graphs[$pos][$key][1] -= $flow_cur;
				// 逆辺の容量を増やす
				$this->_graphs[$edges[0]][$edges[2]][1] += $flow_cur;
				return $flow_cur;
			}
		}

		// パスがない場合
		return 0;
	}
}
