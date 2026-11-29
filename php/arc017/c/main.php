<?php


[$n, $x] = fscanf(STDIN, "%d %d");
$ws = [];
for($i = 0; $i < $n; $i++) {
	[$w] = fscanf(STDIN, "%d");
	$ws[] = $w;
}


$ans = 0;
$halves = [];
function knapsack($i, $weight, $half_count): void {
	global $n, $x_centers, $ws, $close_sum, $halves;

	// 再帰完了条件
	if($weight === $x_centers) {
		$close_sum++;
		return;
	}
	if($weight > $x_centers) {
		return;
	}
	if($i === $half_count) {
		if(isset($halves[$weight]) === true) {
			$halves[$weight] += 1;
		} else {
			$halves[$weight] = 1;
		}
		return;
	}
	$weight_cur = $ws[$i];

	// 加える
	knapsack($i + 1, $weight + $weight_cur, $half_count);

	// 加えない
	knapsack($i + 1, $weight, $half_count);
}

$halves = [];
knapsack(0, 0, intdiv($n, 2));
$halves1 = $halves;

$halves = [];
knapsack(intdiv($n, 2), 0, $n);
$halves2 = $halves;

// この部分が高速
foreach ($halves1 as $half1 => $count1) {
	$half2 = $x - $half1;
	$count2 = $halves2[$half2] ?? 0;
	$ans += $count1 * $count2;
}



echo $ans . PHP_EOL;


