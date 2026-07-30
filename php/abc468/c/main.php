<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
$qs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//echo cnt([1, 2, 3]) . PHP_EOL;
//echo cnt($ps) . PHP_EOL;
//echo cnt($qs) . PHP_EOL;
$ans = cnt($qs) - cnt($ps) - 1;
if($ans < 0) {
    echo 0 . PHP_EOL;
} else {
    echo $ans . PHP_EOL;
}

function cnt(array $ps): int {
    global $n;
    $total_cnt = 0;
    $rests = range(1, $n);
    for($i = 0; $i < $n; $i++) {
        $p = $ps[$i];
        $cnt = 1;
        foreach ($rests as $rest) {
            if($p === $rest) {
                break;
            }
            $cnt++;
        }

        $total_cnt += ($cnt - 1) * gmp_intval(gmp_fact($n - $i - 1));
        unset($rests[$p - 1]);
    }
    return $total_cnt;
}




//$p_dec = decbin(implode('', $ps));
//$q_dec = decbin(implode('', $qs));
//
////echo $p_dec . PHP_EOL;
////echo $q_dec . PHP_EOL;
//
//$p = implode('', $ps);
//$q = implode('', $qs);
//
//
//$num = 0;
//$length = strlen($p);
//for($i = 0; $i < $length; $i++) {
//    $num = $num * 3+ intval($p[$i]);
//}
//echo $num;
//
//$num = 0;
//$length = strlen($q);
//for($i = 0; $i < $length; $i++) {
//    $num = $num * 3 + intval($q[$i]);
//}
//echo $num;
