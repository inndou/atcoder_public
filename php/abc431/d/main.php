<?php

[$n] = fscanf(STDIN, "%d");
$whbs = [];
$weight_sum = 0;
for($i = 1; $i <= $n; $i++) {
    [$weight, $head, $body] = fscanf(STDIN, "%d %d %d");
    $weight_sum += $weight;
    $whbs[] = [$weight, $head, $body];
}

$w_max = intdiv($weight_sum, 2);

$dps = [];
$dps[0] = 0;
for($i = 1; $i <= $n; $i++) {
    [$weight, $head, $body] = $whbs[$i - 1];
    $nexts = $dps;
    foreach($dps as $weight_pre => $point_pre){
        // $head
        if($weight_pre + $weight <= $w_max) {
            if(isset($nexts[$weight_pre + $weight])) {
                $nexts[$weight_pre + $weight] = max($nexts[$weight_pre + $weight], $dps[$weight_pre] + $head);
            } else {
                $nexts[$weight_pre + $weight] = $dps[$weight_pre] + $head;
            }
        }

        // $body
        if(isset($nexts[$weight_pre])) {
            $nexts[$weight_pre] = max($nexts[$weight_pre], $dps[$weight_pre] + $body);
        } else {
            $nexts[$weight_pre] = $dps[$weight_pre] + $body;
        }
    }
    $dps = $nexts;
}

$ans = -1;
foreach ($dps as $weight => $point) {
    if($weight > intdiv($weight_sum, 2)){
        continue;
    }

    $ans = max($ans, $point);
}

echo $ans . PHP_EOL;



////$w_max = 11; // TODO
//$w_max = intdiv(500 * $n , 2); // TODO
//
////$dps = array_fill(0, $n + 1, []);
//$dps = [];
//$dps[0] = 0;
//$w_sum = 0;
//for($i = 1; $i <= $n; $i++) {
//    $stdin = trim(fgets(STDIN));
//	[$w, $h, $b] = array_map('intval', explode(' ', $stdin));
//
//    foreach ($dps as $j => $value) {
//        // 頭に追加
//        if(isset($dps[$j + $w]) === true) {
//            $dps[$j + $w] = max($dps[$j + $w], $value + $h);
//        } else {
//            $dps[$j + $w] = $value + $h;
//        }
//        // 体に追加
//        if(isset($dps[$j]) === true) {
//            $dps[$j] = max($dps[$j], $value + $b);
//        } else {
//            $dps[$j] = $value + $b;
//        }
//    }
//
//    $w_sum += $w;
//}
//
//$ans = 0;
//for($i = 0; $i <= intdiv($w_sum,  2); $i++) {
////for($i = 0; $i <= $w_sum; $i++) {
////    if($dps[$n][$i] > 0 ) {
////        echo $dps[$n][$i] . PHP_EOL;
////    }
//    if(isset($dps[$i]) === false) continue;
//    $ans = max($ans, $dps[$i]);
//}
//echo $ans . PHP_EOL;


// TODO 20260104 MLEとなりがち・
//   - head/bodyの差分で上限下限をとる場合、TLEとなりがち。和分で上限ととる
//   - $dps = array_fill(0, $n + 1, []); とすることでギリ防げるが、1次元に落とす練習をしておく

