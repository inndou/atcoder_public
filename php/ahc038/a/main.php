<?php

[$n, $m, $v] = fscanf(STDIN, "%d %d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = [];
for($i = 0; $i < $n; $i++) {
	$stdin = trim(fgets(STDIN));
	$ss[] = str_split($stdin);
}

$ts = [];
for($i = 0; $i < $n; $i++) {
	$stdin = trim(fgets(STDIN));
	$ts[] = str_split($stdin);
}

// パラメータ
$term_max = 1000;

// 木の設計
$trees = [[0, 0], [0, 1], [1, 2]]; // [parent, L]
$root_branch_number = count($trees);
echo $root_branch_number . PHP_EOL;
foreach ($trees as $key => $branches) {
	if($key === 0) {
		continue;
	}
	[$p, $l] = $branches; // parent, length
	echo "$p $l" . PHP_EOL;
}

// 根の設計
echo "$trees[0][0] $trees[0][1]" . PHP_EOL;

// 節の初期値
$branch_status = [];
foreach ($trees as $key => $branches) {
	if($key === 0) {
		continue;
	}

	$parent = $branches[0];
	$length = $branches[1];
	$branch_status[$parent][] = [
		'position' => $key,
		'length' => $length,
		'direction' => 1,
		'can_hold' => true,
		'is_holding' => false,
	];
}

foreach($branch_status as $key => $branch_status_values) {
	if(count($branch_status_values) === 0) {
		$branch_status[$key]['can_hold'] = false;
	}
}


for($i = 0; $i < $root_branch_number; $i++) {
	$branch_status[] = [
		'direction' => 1,
		'can_hold' => true,
		'is_holding' => false,
	];
}



// 動き
for($tern = 0; $tern < $term_max; $tern++) {
	// 全体の動き
	// U、D、L、R, .
	$root_dir = 'U';
	if($root_dir === 'U') {
		$trees[0][0]--;
	} elseif($root_dir === 'D') {
		$trees[0][0]++;
	} elseif($root_dir === 'L') {
		$trees[0][1]--;
	} elseif($root_dir === 'R') {
		$trees[0][1]++;
	}

	// 枝の動き
	// L、R、 .
	// TODO 再帰処理
	$node_dir = 'L';
//	foreach ($branch_status as $key => $branch_status_values) {
//		foreach ($branch_status_values as $branch_status_value) {
//			$position = $branch_status_value['position'];
//			$length = $branch_status_value['length'];
//			$direction = $branch_status_value['direction'];
//			$can_hold = $branch_status_value['can_hold'];
//			$is_holding = $branch_status_value['is_holding'];
//
//			if($direction === 'L') {
//				$trees[$position][1] = ($trees[$position][1] - 1) % 4;
//			} elseif($direction === 'R') {
//				$trees[$position][1] = ($trees[$position][1] + 1) % 4;
//			}
//		}
//	}

	// 葉の動き
	// P、.
	leafMove($branch_status);
	// TODO 再帰処理

}


function leafMove($branch_status) {
	global $s_maps, $ts;
	// 再帰完了条件

	foreach ($branch_status as $key => $branch_status_values) {
		$position = $branch_status_values['position'];
		$length = $branch_status_values['length'];
		$direction = $branch_status_values['direction'];
		$can_hold = $branch_status_values['can_hold'];
		$is_holding = $branch_status_values['is_holding'];

	}

}















































