<?php

fscanf(STDIN, "%d", $n);
fscanf(STDIN, "%s", $s);
$ss = str_split($s, 1);
$c = fgets(STDIN);
$cs = explode(" ", trim($c));

$s_count = strlen($s);


$min_cost = PHP_INT_MAX;
// 0 10 10 11 01 01 のパターン
for($i = 0; $i < intdiv(($s_count - 1), 2); $i++) {
	// ターゲット
	$replace = '0' . str_repeat('10', $i) . '11' . str_repeat('01', intdiv(($s_count - 1), 2) - $i);
	// 置換コスト
	$replaces = str_split($replace, 1);

	$cost = 0;
	for($j = 0; $j < $s_count; $j++) {
		if($ss[$j] !== $replaces[$j]) {
			$cost += $cs[$j];
		}
	}
	$min_cost = min($min_cost, $cost);
}

// 10 10 10 11 01 01 のパターン
for($i = 0; $i < intdiv(($s_count), 2); $i++) {
	// ターゲット
	$replace = '' . str_repeat('10', $i) . '11' . str_repeat('01', intdiv(($s_count - 1), 2) - $i);
	// 置換コスト
	$replaces = str_split($replace, 1);

	$cost = 0;
	for($j = 0; $j < $s_count; $j++) {
		if($ss[$j] !== $replaces[$j]) {
			$cost += $cs[$j];
		}
	}
	$min_cost = min($min_cost, $cost);
}

// 1 01 01 00 10 10 のパターン
for($i = 0; $i < intdiv(($s_count - 1), 2); $i++) {
	// ターゲット
	$replace = '1' . str_repeat('01', $i) . '00' . str_repeat('10', intdiv(($s_count - 1), 2) - $i);
	// 置換コスト
	$replaces = str_split($replace, 1);

	$cost = 0;
	for($j = 0; $j < $s_count; $j++) {
		if($ss[$j] !== $replaces[$j]) {
			$cost += $cs[$j];
		}
	}
	$min_cost = min($min_cost, $cost);
}

// 01 01 01 00 10 10 のパターン
for($i = 0; $i < intdiv(($s_count), 2); $i++) {
	// ターゲット
	$replace = '' . str_repeat('01', $i) . '00' . str_repeat('10', intdiv(($s_count - 1), 2) - $i);
	// 置換コスト
	$replaces = str_split($replace, 1);

	$cost = 0;
	for($j = 0; $j < $s_count; $j++) {
		if($ss[$j] !== $replaces[$j]) {
			$cost += $cs[$j];
		}
	}
	$min_cost = min($min_cost, $cost);
}

echo $min_cost . PHP_EOL;




//$total_normal_cost = 0;
//$selected_normal_cost = 0;
//$selected_select_cost = 0;
//$normal_cost_select_cost_gap_max = 0;
//for($i = 1; $i < $n; $i += 2) {
//	// 01にするコスト
//	$normal_cost = 0;
//	if($ss[$i] === '1') {
//		$normal_cost += $cs[$i];
//	}
//	if($ss[$i + 1] === '0') {
//		$normal_cost += $cs[$i + 1];
//	}
//	// 00にするコスト
//	$select_cost = 0;
//	if($ss[$i] === '1') {
//		$normal_cost += $cs[$i];
//	}
//	if($ss[$i + 1] === '1') {
//		$normal_cost += $cs[$i + 1];
//	}
//	// 01にするコストと00にするコストの小さい方を選択
//	$normal_cost_select_cost_gap = $normal_cost - $select_cost;
//	if($normal_cost_select_cost_gap < $normal_cost_select_cost_gap_max){
//		$normal_cost_select_cost_gap_max = $normal_cost_select_cost_gap;
//		$selected_normal_cost = $normal_cost;
//		$selected_select_cost = $select_cost;
//	}
//	$total_normal_cost += $normal_cost;
//}
//$hoge = '';
