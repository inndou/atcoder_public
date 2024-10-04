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
$trees = [[0, 0], [0, 1]]; // [parent, L]
$root_branch_number = count($trees) - 1;
echo $root_branch_number . PHP_EOL;
foreach ($trees as $key => $branches) {
	if($key === 0) {
		continue;
	}
	[$p, $l] = $branches; // parent, length
	echo "$p $l" . PHP_EOL;
}

// 根の設計
echo "$trees[0] $trees[1]" . PHP_EOL;

// 節の初期値
$branch_status = [];
$branch_status = array_fill(1, $root_branch_number, [
	'direction' => 1,
	'is_holding' => false,
]);

// 動き
for($tern = 0; $tern < $term_max; $tern++) {
	// 全体の動き
	// U、D、L、R, .
	$total_dir = 1;
	foreach ($branch_status as $i => $branches) {
		if($total_dir === 1) {
			$branches[1] = 1;
		}
	}

	// 枝の動き
	// L、R、 .

	// 葉の動き
	// P、.
}

















































