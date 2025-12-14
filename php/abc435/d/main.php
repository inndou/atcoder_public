<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; $i++) {
    [$x, $y] = fscanf(STDIN, "%d %d");
    $x--; $y--;
    $graphs[$y][] = $x;
    // TODO 逆向きのグラフ
}

[$q] = fscanf(STDIN, "%d");

$colors = array_fill(0, $n, 'w');

for($i = 0; $i < $q; $i++) {
    [$query, $v] = fscanf(STDIN, "%d %d");
    $v--;
    if($query === 1) {
        $queue = new SplQueue();
        $queue->enqueue($v);
        if ($colors[$v] === 'b') {
             continue;
        }
        $colors[$v] = 'b';

        while($queue->isEmpty() === false) {
            $node = $queue->dequeue();

            foreach ($graphs[$node] as $neighbor_node) {
                // 黒
                if ($colors[$neighbor_node] === 'b') {
                    continue;
                }

                $queue->enqueue($neighbor_node);
                $colors[$neighbor_node] = 'b';
            }
        }
    } else {
        if($colors[$v] === 'b') {
            echo 'Yes' . PHP_EOL;
        } else {
            echo 'No' . PHP_EOL;
        }
    }
}



// TODO 20251214 逆グラフ。初回から黒の場合は、bfsを回さない