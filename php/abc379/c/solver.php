<?php
/**
 * Created by IntelliJ IDEA.
 * User: naniw
 * Date: 2024/11/2024/11/10
 * Time: 03:15
 */

$queue = new SplPriorityQueue();
for($i = 0; $i < 3; $i++) {
	$queue->insert($i, $i);
}
echo $queue->top() . PHP_EOL;
echo $queue->extract() . PHP_EOL;
echo $queue->top() . PHP_EOL;
echo $queue->extract() . PHP_EOL;
