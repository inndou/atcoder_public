<?php
/**
 * Created by IntelliJ IDEA.
 * User: Takashi
 * Date: 2024/05/2024/05/07
 * Time: 15:34
 */

$queue = new SplPriorityQueue();
$range = 3;
$key_values = [];
$max_max = 0;
foreach ($key_values as $key => $value) {
	$queue->insert([$key, $value], $value);

	if($key < $range) { // 連続した範囲を取得するまで待機
		continue;
	}

	while (true) {
		$key_value_maxes = $queue->top();
		$key_max = $key_value_maxes[0];
		$value_max = $key_value_maxes[1];
		if ($key_max <= $key - $range) {
			// 連続した範囲外から最大値を取得した場合、やり直す
			$queue->next();
		} else {
			$max = $value_max;
			break;
		}
	}

	$max_max = max($max_max, $max);
}