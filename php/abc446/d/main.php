<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dps = [];
// 最長増加部分列の配列ではなく、途中から中央に付近にも、その文字番目の最小値が更新される
$length = 0;
$list_poss = []; // $posを利用する問題で使用する

for ($i = 0; $i < $n; $i++) {
    $pos = bisect_left($dps, $as[$i]);
    $list_poss[$i] = $pos;

    // ループ毎の最大長の更新
    if ($pos >= $length) { // dps[$i]は最大で$length + 1
        $dps[] = $as[$i];
        $length++;
    } else {
        // 最大長を更新できない場合、その文字番目の最小値が更新される
        $dps[$pos] = $as[$i];
    }
}

//echo $length, PHP_EOL;
//print_r($list_poss);

$graphs = [];
foreach($list_poss as $key => $pos) {
    $graphs[$pos][$as[$key]] = true;
}
//print_r($graphs);

$length_max = $length;
$max = 0;
$memos = [];
$result_total = 0;
foreach($graphs[0] as $neighbor_node => $_) {
    $result = dfs($neighbor_node, 1);
    $max = max($max, $result);
}
echo $max, PHP_EOL;

function dfs($node, $depth) {
    global $graphs, $length_max, $memos, $max;

    // 再帰完了条件
    if($depth === $length_max) {
        return 1;
    }

    $result_total = 1;
    foreach ($graphs[$depth] as $neighbor_node => $_) {
        if (isset($memos[$depth]) === true) {

            $result = $memos[$depth];
        } else {
            $result = dfs($neighbor_node, $depth + 1);
        }
        if ($neighbor_node === $node + 1) {
            $result_total = max($result_total, $result + 1);
        }
    }
    $max = max($max, $result_total);
    $memos[$depth] = $result_total;
    return $result_total;
}






function bisect_left(array $as, int $target):int {
    $ok = -1;
    $ng = count($as);

    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($as[$mid] < $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $ok++;
    return $ok;
}


// TODO 20260223 LIS系の中で一番シンプルなDPでOK



