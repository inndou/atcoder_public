<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ss = str_split(trim(fgets(STDIN)));
$t = trim(fgets(STDIN));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss[] = 'E';
$ss[] = 'E';
$s = implode('', $ss);

$visiteds = [];
$dists = [];
$dists[$s] = 0;
$queue = new SplQueue();
$queue->enqueue([$s, $n]);

$ans = PHP_INT_MAX;
while ($queue->isEmpty() === false) {
    [$s, $empty_pos]= $queue->dequeue();
    $dist = $dists[$s];

    if($empty_pos === $n && substr($s, 0, $n) === $t) {
        $ans = min($ans, $dist);
        break;
    }

    for($i = 0; $i < $n + 1; $i++) {
        // 空文字を含む
        if($i === $empty_pos || $i === $empty_pos + 1 ) continue;

        $s_0 = $s[$i];
        $s_1 = $s[$i + 1];

        $s[$i] = 'E';
        $s[$i + 1] = 'E';
        $s[$empty_pos] = $s_0;
        $s[$empty_pos + 1] = $s_1;

        // 探索済み
        if(isset($visiteds[$s])) {
            $s[$i] = $s_0;
            $s[$i + 1] = $s_1;
            $s[$empty_pos] = 'E';
            $s[$empty_pos + 1] = 'E';
            continue;
        }

        $queue->enqueue([$s, $i]);
        $visiteds[$s] = true;
        $dists[$s] = $dist + 1;

        $s[$i] = $s_0;
        $s[$i + 1] = $s_1;
        $s[$empty_pos] = 'E';
        $s[$empty_pos + 1] = 'E';

    }
}

if($ans === PHP_INT_MAX) {
    echo '-1' . PHP_EOL;
    exit;
}
echo $ans . PHP_EOL;



//dfs($ss, $n, 0);
//
//if($ans === PHP_INT_MAX) {
//    echo '-1' . PHP_EOL;
//    exit;
//}
//echo $ans . PHP_EOL;
//
//
//
//function dfs(array $ss, int $empty_pos, int $depth) {
//    global $n, $t, $ans, $visiteds;
//
//    // 再帰完了条件
//    if(isset($visiteds[implode('', $ss)])) {
//        if($depth >= $visiteds[implode('', $ss)]) {
//            return;
//        }
//    }
//    $visiteds[implode('', $ss)] = $depth;
//
//    if($depth > 7) {
//        return;
//    }
//
//    if($empty_pos === $n && implode('', array_slice($ss, 0, $n)) === $t) {
////        print($t) . PHP_EOL;
//        $ans = min($ans, $depth);
//        return;
//    }
//    if($depth >= $ans) {
//        return;
//    }
//
//    for($i = 0; $i < $n + 1; $i++) {
//        // 空文字を含む
//        if($i === $empty_pos || $i === $empty_pos + 1 ) continue;
////        if($ss[$i] === '' || $ss[$i + 1] === '') continue;
//
//        $s_0 = $ss[$i];
//        $s_1 = $ss[$i + 1];
//
//        $ss_tmps = $ss;
//        $ss_tmps[$i] = 'E';
//        $ss_tmps[$i + 1] = 'E';
//        $ss_tmps[$empty_pos] = $s_0;
//        $ss_tmps[$empty_pos + 1] = $s_1;
//        dfs($ss_tmps, $i, $depth + 1);
//    }
//}
//


// TODO 20251022 基本は空文字Eの文字列を状態で保持してのbfsで解法ドンピシャである。