<?php


[$n, $k] = fscanf(STDIN, "%d %d");
$stdin = trim(fgets(STDIN));
$ps = explode(' ', $stdin);

$ps = array_flip($ps);
ksort($ps);
$ps = array_values($ps);

$min_queue = new SplPriorityQueue();
$max_queue = new SplPriorityQueue();


for($i = 0; $i < $k; $i++) {
    $min_queue->insert(['pos' => $i, 'value' => $ps[$i]], -$ps[$i]);
    $max_queue->insert(['pos' => $i, 'value' => $ps[$i]], $ps[$i]);
}

$i = 0;
$ans = PHP_INT_MAX;
for($j = $k; $j <= $n; $j++){
    $datas = $min_queue->top();
    while($datas['pos'] < $i){
        $min_queue->extract();
        $datas = $min_queue->top();
    }
    $min = $datas['value'];

    $datas = $max_queue->top();
    while($datas['pos'] < $i){
        $max_queue->extract();
        $datas = $max_queue->top();
    }
    $max = $datas['value'];

    $ans = min($ans, $max - $min);

    if($j !== $n) {
        $min_queue->insert(['pos' => $j, 'value' => $ps[$j]], -$ps[$j]);
        $max_queue->insert(['pos' => $j, 'value' => $ps[$j]], $ps[$j]);
    }

    $i++;
}

echo $ans . PHP_EOL;












$ps = array_map(function ($x) {return $x - 1;}, $ps);
$subsets = array_flip($ps);
ksort($subsets);

$subset_max = PHP_INT_MIN;
$subset_max = PHP_INT_MIN;
// 除外ヒープ
$queue_max = new SplPriorityQueue();
$queue_min = new SplPriorityQueue();
$ans = PHP_INT_MAX;
for($i = 0; $i < $n; $i++) {
    if($i < $k - 1) {
        $queue_max->insert([$subsets[$i], $i], $subsets[$i]);
        $queue_min->insert([$subsets[$i], $i], -$subsets[$i]);
        continue;
    }

    $queue_max->insert([$subsets[$i], $i], $subsets[$i]);
    $queue_min->insert([$subsets[$i], $i], -$subsets[$i]);

    $subset_max = extractHeapTop($queue_max, $i);
    $subset_min = extractHeapTop($queue_min, $i);
    $ans = min($ans, $subset_max - $subset_min);
}

echo $ans . PHP_EOL;

function extractHeapTop($queue, $i_cur) {
    global $visiteds;
    while (!$queue->isEmpty()) {
        [$subset_min_max, $i] = $queue->top();
        if($i <= $i_cur - $visiteds) {
            $queue->extract();
        } else {
            return $subset_min_max;
        }
    }

    return null;
}
//
//
//
//
//
//
//
//
//
//
////[$n, $k] = fscanf(STDIN, "%d %d");
////$p = trim(fgets(STDIN));
////$ps = explode(' ', $p);
////
////$key_values = [];
////foreach ($ps as $value => $p) {
////	$key_values[$p] = $value + 1;
////}
////
////ksort($key_values);
////
////$ans = PHP_INT_MAX;
////$queue_for_max = new SplPriorityQueue();
////$queue_for_min = new SplPriorityQueue();
////
////foreach ($key_values as $value => $index) {
////	$queue_for_max->insert([$value, $index], $index);
////	$queue_for_min->insert([$value, $index], -$index);
////
////	if($value < $k) { // 連続したk個の値を取得するまで待機
////		continue;
////	}
////
////	while (true) {
////		$value_indexes_maxes = $queue_for_max->top();
////		$value_max = $value_indexes_maxes[0];
////		$index_max = $value_indexes_maxes[1];
////		if ($value_max <= $value - $k) {
////			$queue_for_max->next();
////		} else {
////			$max = $index_max;
////			break;
////		}
////	}
////
////	while (true) {
////		$value_indexes_mines = $queue_for_min->top();
////		$value_min = $value_indexes_mines[0];
////		$index_min = $value_indexes_mines[1];
////		if ($value_min <= $value - $k) {
////			$queue_for_min->next();
////		} else {
////			$min = $index_min;
////			break;
////		}
////	}
////
////	$ans = min($max - $min, $ans);
////}
////
////echo $ans . PHP_EOL;
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
////
