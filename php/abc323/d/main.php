<?php

[$n] = fscanf(STDIN, "%d");

$queue = new SplPriorityQueue();
for($i = 0; $i < $n; $i++) {
    [$size, $count] = fscanf(STDIN, "%d %d");
    $queue->insert([$size, $count], -$size);
}

$ans = 0;
while($queue->isEmpty() === false) {
    [$size, $count] = $queue->extract();
    while($queue->isEmpty() === false && $queue->top()[0] === $size) {
        [$size_add, $count_add] = $queue->extract();
        $count += $count_add;
    }

    if($count >= 2) {
        $queue->insert([$size * 2, intdiv($count, 2)], -($size * 2)); // 追加
        if($count % 2 === 1) {
            $ans++;
        }
    } else {
        $ans += $count;
    }
}

echo $ans . PHP_EOL;


//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$base_scs = [];
//for ($i = 0; $i < $n; $i++) {
////while ($stdin = trim(fgets(STDIN))) {
//    $stdin = trim(fgets(STDIN));
//	[$s, $c] = explode(' ', $stdin);
//    $base = $s;
//    while ($base % 2 === 0) {
//        $base = intdiv($base, 2);
//    }
//    $base_scs[strval($base)] ??= [];
//    $base_scs[strval($base)][$s] ??= 0;
//    $base_scs[strval($base)][$s] += intval($c);
//}
//
//
//$LIMIT =60;
//$ans = 0;
//foreach ($base_scs as $base => $scs) {
//    $base = gmp_intval($base);
//    $array = [];
//    for($i = 0; $i < $LIMIT; $i++) {
//        if($base > gmp_pow(10, 19)) {
//            continue;
//        }
//        $key = gmp_strval($base);
//        if(isset($scs[$key])) {
//            $array[$key] = $scs[$key];
//        } else {
//            $array[$key] = 0;
//        }
//        $base = gmp_mul($base, 2);
//    }
//
//    foreach ($array as $s => $c) {
//        $c = $array[$s]; // refresh
//        if(isset($array[$s * 2])) {
//            $array[$s * 2] += intdiv($c, 2);
//            $array[$s] = $c % 2;
//        }
//    }
//
//    foreach ($array as $s => $c) {
//        $ans += $c;
//    }
//}
//
//echo $ans . PHP_EOL;



// 20251122 pythonのコードの方が分かりやすい(ヒープでの実装。同じサイズのヒープは抜き出してまとめて処理する)























