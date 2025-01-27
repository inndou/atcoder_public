<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$cs = [];
while ($stdin = trim(fgets(STDIN))) {
	$cs[] = str_split($stdin);
}

$flow_max = new MaximumFlow($n * 2 + 2);

for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $n; $j++) {
        if($cs[$i][$j] === '#') {
            $flow_max->addEdge($i, $j + $n, 1);
        }
    }
}

for($i = 0; $i < $n; $i++) {
    $flow_max->addEdge($n * 2, $i, 1); // 入口
    $flow_max->addEdge($i, $n * 2 + 1, 1); // 出口
}


echo $flow_max->flowMax($n * 2, $n * 2 + 1) . PHP_EOL;

class MaximumFlow
{
    private int $_size = 0;
    private array $_graphs;
    private array $_visiteds;


    public function __construct(int $n)
    {
        $this->_size = $n;
        $this->_graphs = array_fill(0, $n, []);
    }


    public function addEdge($from, $to, $flow_max)
    {
        $this->_graphs[$from][] = [$to, $flow_max, count($this->_graphs[$to])];
        $this->_graphs[$to][] = [$from, 0, count($this->_graphs[$from]) - 1];
    }


    public function flowMax(int $from, int $to)
    {
        $flow_max = 0;
        while (true) {
            $this->_visiteds = array_fill(0, $this->_size, false);
            $flow = $this->dfs($from, $to, PHP_INT_MAX);

            if ($flow === 0) {
                break;
            }
            $flow_max += $flow;
        }

        return $flow_max;
    }


    public function dfs($pos, $target_pos, $flow_pre)
    {
        // 再帰完了条件
        if ($pos === $target_pos) {
            return $flow_pre;
        }

        $this->_visiteds[$pos] = true;

        foreach ($this->_graphs[$pos] as $key => $edges) {
            // 探索済み
            if ($this->_visiteds[$edges[0]] === true) {
                continue;
            }

            // 容量0
            if ($edges[1] == 0) {
                continue;
            }

            $flow_cur = $this->dfs($edges[0], $target_pos, min($flow_pre, $edges[1]));

            if ($flow_cur > 0) {
                $this->_graphs[$pos][$key][1] -= $flow_cur;
                $this->_graphs[$edges[0]][$edges[2]][1] += $flow_cur;

                return $flow_cur;
            }
        }
        return 0;
    }
}
