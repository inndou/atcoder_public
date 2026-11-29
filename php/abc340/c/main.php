<?php

// TODO 6/27 ok

[$n] = fscanf(STDIN, "%d");

// TODO heapでokだった？

$memos = [];
$memos[1] = 0;
echo dfs($n, 0) . PHP_EOL;

function dfs(int $x): int {
    global $memos;
    if(isset($memos[$x])) {
        return $memos[$x];
    }

    $value = $x;
    $lower = intdiv($x, 2);
    $value += dfs($lower, $value);
    $upper = intdiv($x + 1, 2);
    $value += dfs($upper, $value);

    $memos[$x] = $value;
    return $value;
}





//$queue = new SplPriorityQueue();
//$queue->insert($n, $n);
//
//
//$dps = [];
//$cost = dfs($n);
//echo $cost . PHP_EOL;
//
//function dfs($x) {
//    global $dps;
//
//    // 再帰完了条件
//    if($x < 2) {
//        return 0;
//    }
//
//    $cost = 0;
//    $value = intdiv($x, 2);
//    if(isset($dps[$value])) {
//        $cost += $dps[$value];
//    } else {
//        $dps[$value] = dfs($value);
//        $cost += $dps[$value];
//    }
//
//    $value = intdiv($x + 1, 2);
//    if(isset($dps[$value])) {
//        $cost += $dps[$value];
//    } else {
//        $dps[$value] = dfs($value);
//        $cost += $dps[$value];
//    }
//
//    $cost += $x;
//    return $cost;
//}

//$queue = new SplPriorityQueue();
//$queue->insert($n, $n);
//
//$ans = 0;
//while ($queue->top() !== 1) {
//    $value = $queue->extract();
//    $ans += $value;
//    $queue->insert(intdiv($value, 2), intdiv($value, 2));
//    $queue->insert(intdiv($value + 1, 2), intdiv($value + 1, 2));
//}
//
//echo $ans . PHP_EOL;
//
//$queue = new SplPriorityQueue();
//$queue->insert($n, $n);
//
//$dists[$n] = 1;
//$ans = 0;
//$count = 0;
//while(true) {
//    if(count($dists) === 0) {
//        echo $ans . PHP_EOL;
//        break;
//    }
//
//    $x = array_key_first($dists);
//    $dists[$x]--;
//    if($dists[$x] === 0) {
//        unset($dists[$x]);
//    }
//    $ans += $x;
//    $x1 = intdiv($x + 1, 2);
//    if($x1 !== 1) {
//        $dists[$x1] ??= 0;
//        $dists[$x1]++;
//    }
//    $x2 = intdiv($x, 2);
//    if($x2 !== 1) {
//        $dists[$x2] ??= 0;
//        $dists[$x2]++;
//    }
//    $count++;
//}
//echo $count . PHP_EOL;
//
//
////$ans = 0;
////while(true) {
////    if($queue->isEmpty() === true || $queue->top() === 1) {
////        echo $ans . PHP_EOL;
////        break;
////    }
////    $x = $queue->extract();
////
////    $ans += $x;
////    $x1 = intdiv($x + 1, 2);
////    if($x1 !== 1) {
////        $queue->insert($x1, $x1);
////    }
////    $x2 = intdiv($x, 2);
////    if($x2 !== 1) {
////        $queue->insert($x2, $x2);
////    }
////}
//
//
//
////$memos = [];
////function divide($num) {
////	global $memos;
////
////	// 再帰完了条件
////	if(isset($memos[$num]) === true) {
////		return $memos[$num];
////	}
////	if($num < 2) {
////		return 0;
////	}
////
////	$cost = $num;
////	$cost += divide(intdiv($num, 2));
////
////	$cost += divide(intdiv($num - 1 + 2, 2));
////
////	$memos[$num] = $cost;
////	return $cost;
////}
////
////echo divide($n) . PHP_EOL;

// 20251212 TODO スライム問題の解法でもメモ化再帰でもok(こちらが短め)
// 20251224 TODO メモ化再帰に慣れる


