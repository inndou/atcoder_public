<?php




[$n] = fscanf(STDIN, "%d");

$memos = [];
function divide($num) {
	global $memos;

	// 再帰完了条件
	if(isset($memos[$num]) === true) {
		return $memos[$num];
	}
	if($num < 2) {
		return 0;
	}

	$cost = $num;
	$cost += divide(intdiv($num, 2));

	$cost += divide(intdiv($num - 1 + 2, 2));

	$memos[$num] = $cost;
	return $cost;
}

echo divide($n) . PHP_EOL;
