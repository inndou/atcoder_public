<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    [$s] = fscanf(STDIN, "%s");


    // 一番長い連続
    $cnt = 1;
    $start_pos = 0;
    $longest_cnt = 0;
    $longest_start_pos = 0;
    $longest_end_pos = 0;
    $longest_char = '';
    $s_pre = $s[0];
    for($j = 1; $j < $n; $j++) {
        $s_cur = $s[$j];
        if($s_cur === $s_pre) {
            $cnt++;
        } else {
            $cnt = 1;
            $start_pos = $j;
        }
        if($cnt > $longest_cnt) {
            $longest_cnt = $cnt;
            $longest_start_pos = $start_pos;
            $longest_end_pos = $j;
            $longest_char = $s_cur;
        }
        $s_pre = $s_cur;
    }

    if($longest_cnt === $n) { // 枝切り
        echo 0 . PHP_EOL;
        continue;
    }

    $ans = 0;
//    if($n % 2 === 0) {
        $ans += calc(0, $longest_start_pos, $s, $longest_char);
        $ans += calc($longest_end_pos + 1, $n, $s, $longest_char);
//    } else {
//        $ans += calc($middle + 1, $n, $s);
//        $ans += calcRev($middle, $n, $s);
//    }
    echo $ans . PHP_EOL;
}

function calc(int $start_pos, int $end_pos, string &$s, string $longest_char): int {
    if($longest_char === '1') {
        $target_char = '0';
    } else {
        $target_char = '1';
    }

    $score = $end_pos - $start_pos;
    for($pos = $start_pos; $pos < $end_pos; $pos++) {
        if($s[$pos] === $longest_char) $score += 1;
    }

    return $score;
}

//function calcRev(int $middle, int $n, string &$s): int {
//    $end_pos = $n;
//    for ($pos = $n - 1; $pos >= $middle; $pos--) {
//        if ($s[$pos] === '1') $end_pos = $pos;
//    }
//
//    if($end_pos === $n) {
//        $score = 0;
//    } else {
//        $score = $n - $end_pos;
//    }
//    for ($pos = $n - 1; $pos >= $end_pos; $pos--) {
//        if ($s[$pos] === '0') $score += 1;
//    }
//
//    return $score;
//}

// TODO 3つめのテストケースに合う方法を考える
// 0が一番多い区間
// 1と0どちらでもok
























