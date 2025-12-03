<?php

[$n, $q] = fscanf(STDIN, "%d %s");

$dragons = [];
for($i = $n - 1; $i >= 0; $i--) {
    $dragons[] = [$i + 1, 0]; // 末尾が頭
}

for($i = 0; $i < $q; $i++) {
    $queries = explode(' ', trim(fgets(STDIN)));

    if($queries[0] === '1') {
        $c = $queries[1];
        $heads = $dragons[count($dragons) - 1];
        if($c === 'U') $heads[1]++;
        if($c === 'D') $heads[1]--;
        if($c === 'L') $heads[0]--;
        if($c === 'R') $heads[0]++;
        $dragons[] = $heads;
    } else {
        $p = $queries[1];
        $positions = $dragons[count($dragons) - $p];
        echo "$positions[0] $positions[1]" . PHP_EOL;
    }
}



//$queue = [];
//for ($i = 1; $i <= $n; $i++) {
//	$queue[] = [$i, 0];
//}
//rsort($queue); // 末尾が頭とする
//
//$head_index = count($queue) - 1;
//$body_length = count($queue);
//while ($stdin = fscanf(STDIN, "%d %s")) {
//	[$flag, $order] = $stdin;
//	if($flag === 1) {
//		$head_key = array_key_last($queue);
//		$heads = $queue[$head_key];
//		switch ($order) {
//			case 'R':
//				$queue[] = [$heads[0] + 1, $heads[1]];
//				break;
//			case 'L':
//				$queue[] = [$heads[0] - 1, $heads[1]];
//				break;
//			case'U':
//				$queue[] = [$heads[0], $heads[1] + 1];
//				break;
//			case 'D':
//				$queue[] = [$heads[0], $heads[1] - 1];
//				break;
//		}
//		$tail_key = array_key_first($queue);
//		$head_index++;
//	} else {
//		$hoge = $head_index - ($order - 1);
//		echo "{$queue[$hoge][0]} {$queue[$hoge][1]}" . PHP_EOL;
//	}
//}
//
//
//// TODO array_key_last
//// TOD end と key
//// TODO unsetが遅い原因
//
//
//
//
//
