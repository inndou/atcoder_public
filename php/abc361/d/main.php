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
$t = $t . 'EE';

$start_queue = new SplQueue();
$start_queue->enqueue($s);
$start_dists = [];
$start_dists[$s] = 0;
$end_queue = new SplQueue();
$end_queue->enqueue($t);
$end_dists = [];
$end_dists[$t] = 0;

// TODO start == end の場合の処理
if($s === $t) {
    echo '0' . PHP_EOL;
    exit;
}

$ans = PHP_INT_MAX;
// TODO 両方とも存在
while ($start_queue->isEmpty() === false && $end_queue->isEmpty() === false) {
    // TODO 大きさ判定
    if($start_queue->count() <= $end_queue->count()) {
        $s = $start_queue->dequeue();
        $dist = $start_dists[$s];

        // TODO 合流判定
        if(isset($end_dists[$s])) {
            $ans = $dist + $end_dists[$s];
            break;
        }

        for($i = 0; $i < $n + 1; $i++) {
            $s_0 = $s[$i];
            $s_1 = $s[$i + 1];

            // 空文字を含む
            if($s_0 === 'E' || $s_1 === 'E') continue;

            $empty_pos = strpos($s, 'E');
            $s[$i] = 'E';
            $s[$i + 1] = 'E';
            $s[$empty_pos] = $s_0;
            $s[$empty_pos + 1] = $s_1;

            // 探索済み
            if(isset($start_dists[$s])) {
                $s[$i] = $s_0;
                $s[$i + 1] = $s_1;
                $s[$empty_pos] = 'E';
                $s[$empty_pos + 1] = 'E';
                continue;
            }

            $start_queue->enqueue($s);
            $start_dists[$s] = $dist + 1;

            $s[$i] = $s_0;
            $s[$i + 1] = $s_1;
            $s[$empty_pos] = 'E';
            $s[$empty_pos + 1] = 'E';
        }
    } else {
        $s = $end_queue->dequeue();
        $dist = $end_dists[$s];

        // TODO 合流判定
        if (isset($start_dists[$s])) {
            $ans = $dist + $start_dists[$s];
            break;
        }

        for ($i = 0; $i < $n + 1; $i++) {
            $s_0 = $s[$i];
            $s_1 = $s[$i + 1];

            // 空文字を含む
            if ($s_0 === 'E' || $s_1 === 'E') continue;

            $empty_pos = strpos($s, 'E');
            $s[$i] = 'E';
            $s[$i + 1] = 'E';
            $s[$empty_pos] = $s_0;
            $s[$empty_pos + 1] = $s_1;

            // 探索済み
            if (isset($end_dists[$s])) {
                $s[$i] = $s_0;
                $s[$i + 1] = $s_1;
                $s[$empty_pos] = 'E';
                $s[$empty_pos + 1] = 'E';
                continue;
            }

            $end_queue->enqueue($s);
            $end_dists[$s] = $dist + 1;

            $s[$i] = $s_0;
            $s[$i + 1] = $s_1;
            $s[$empty_pos] = 'E';
            $s[$empty_pos + 1] = 'E';
        }
    }
}

if($ans === PHP_INT_MAX) {
    echo '-1' . PHP_EOL;
    exit;
}
echo $ans . PHP_EOL;




class Queue {
    private $_queue;
    private $_count = 0;
    private $_length = 0;

    public function enqueue(array $array) {
        $this->_queue[] = $array;
        $this->_length++;
    }

    public function dequeue() {
        if($this->_length <= 0) {
            return null;
        }
        $result = $this->_queue[$this->_count];
        $this->_count++;
        $this->_length--;

        return $result;
    }

    public function isEmpty() {
        if($this->_length === 0) {
            return true;
        }
        return false;
    }
}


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
// TODO 双方向BFS $tもEEをつける
// TODO パフォーマンスアップのためのテスト $queueを利用しないbfs 逆に若干遅くなる

// TODO パフォーマンスアップのためのテスト 文字列キーの配列を$bitキーの配列に

