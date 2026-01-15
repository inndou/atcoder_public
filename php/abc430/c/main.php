<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $a, $b] = fscanf(STDIN, "%d %d %d");
$s = trim(fgets(STDIN));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$j = 0;
$k = 0;
$a_cnt = 0;
$b_cnt = 0;
$ans = 0;
for($i = 0; $i < $n; $i++) {
    while($j < $n && $a_cnt < $a) { // $a の max
        if($s[$j] === 'a') $a_cnt++;
        $j++;
    }

    if($j === $n && $a_cnt < $a) $j++;

    while($k < $n && $b_cnt < $b) {
        if($s[$k] === 'b') $b_cnt++;
        $k++;
    }

    if($k === $n && $b_cnt < $b) $k++;

    if($s[$i] === 'a') $a_cnt--;
    if($s[$i] === 'b') $b_cnt--;

    if($k - $j > 0) {
        $ans += $k - $j;
    }
}
echo $ans . PHP_EOL;

//// bの数ベースでの伸長
//$j = 0;
//$ans = 0;
//$a_cnt = 0;
//$b_cnt = 0;
//for($i = 0; $i < $n; $i++) {
//    while($j < $n && $b_cnt < $b) { // TODO 2個になる前に抜け出す 組合せなどからaが3つ以上連続である場合をとらえきれない
//        if($s[$j] === 'a') {
//            $a_cnt++;
//            $ans = calc($a_cnt, $b_cnt, $ans);
//            $j++;
//        } else {
//            $b_cnt++;
//            if($b_cnt == $b) {
//                $b_cnt--;
//                break;
//            } else {
//                $ans = calc($a_cnt, $b_cnt, $ans);
//                $j++;
//            }
//        }
//    }
//
//    if($j > $i) {
//        if($s[$i] === 'a') {
//            $a_cnt--;
//        } else {
//            $b_cnt--;
//        }
//        $ans = calc($a_cnt, $b_cnt, $ans);
//    } else {
////        if($j < $n) {
//            if ($s[$j] === 'a') {
//                $a_cnt++;
//            } else {
//                $b_cnt++;
//            }
////            $ans = calc($a_cnt, $b_cnt, $ans);
////        }
//        $j++;
//    }
//}
//echo $ans . PHP_EOL;
//
//function calc(int $a_cnt, int $b_cnt, int $ans): int {
//    global $a, $b;
//    if ($a_cnt >= $a && $b_cnt < $b) {
//        $ans++;
//    }
//    return $ans;
//}





// TODO 20260105 j,iを動かすたびに+1する発想だとずれる
//   aの累積和 + aがokな位置の二分探索
//   bの累積和 + bがokな位置の二分探索
//       b - a
//   又は
//   aのwhile文の尺取り法
//   bのwhile文の尺取り法
//       b - a
//       if($j === $n && $a_cnt < $a) $j++;
//       は「文字列の末尾まで見たけど、a が必要数に足りない」という状態を j = n + 1 という“特別な状態”で表すため
//       if ($a_cnt < $a) {
//           pass
//       } else {
//           if ($k > $j) {
//               $ans += $k - $j
//           }
//       }
//       でもok


