<?php

fscanf(STDIN, "%d %d", $h, $w);

$maps = [];
$position_start = [];
for($i = 0; $i < $h; $i++) {
	$a = trim(fgets(STDIN));
	$row_parts = str_split($a, 1);

	foreach ($row_parts as $key => $row_part) {
		if($row_part === 'S') {
			$position_start = [$i, $key];
		}
	}

	$maps[] = $row_parts;
}

fscanf(STDIN, "%d", $n);

$energies = [];
for($i = 0; $i < $n; $i++) {
	$rse = trim(fgets(STDIN));
	[$row, $column, $energy] = explode(' ', $rse);
	$energies[$row - 1][$column - 1] = $energy; // 1とインデックスの調整
}

$direction_columns = [1, 0, -1, 0];
$direction_rows = [0, 1, 0, -1];

$position_energies = [];


// 幅優先探索
// 初期値
$position_energies[] = [
	'position' => $position_start,
	'energy' => $energies[$position_start[0]][$position_start[1]] ?? 0
];
unset($energies[$position_start[0]][$position_start[1]]);
$visited = [];
while (count($position_energies) > 0) {
	['position' => $position_curs, 'energy' => $energy_cur]
		= array_shift($position_energies);
	$visited[$position_curs[0]][$position_curs[1]] = $energy_cur;

	if($energy_cur === 0) {
		continue;
	}

	for ($i = 0; $i < 4; $i++) {
		$direction_column = $direction_columns[$i];
		$direction_row = $direction_rows[$i];

		$position_nexts = [$position_curs[0] + $direction_column, $position_curs[1] + $direction_row];

		// マップの範囲外かどうか
		if ($position_nexts[0] < 0 || $position_nexts[0] >= $h || $position_nexts[1] < 0 || $position_nexts[1] >= $w) {
			continue;
		}

		// 障害物かどうか
		if ($maps[$position_nexts[0]][$position_nexts[1]] === '#') {
			continue;
		}

		// ゴールかどうか
		if ($maps[$position_nexts[0]][$position_nexts[1]] === 'T') {
			echo 'Yes'. PHP_EOL;
			exit;
		}

		// エナジーの計算
		if(isset($energies[$position_nexts[0]][$position_nexts[1]]) === true) {
			if($energies[$position_nexts[0]][$position_nexts[1]] > $energy_cur - 1) {
				$energy_next = $energies[$position_nexts[0]][$position_nexts[1]];
				unset( $energies[$position_nexts[0]][$position_nexts[1]]);
			} else {
				$energy_next = $energy_cur - 1;
			}
		} else {
			$energy_next = $energy_cur - 1;
		}

		// 訪問済みでエナジーがより多いかどうか
		if (isset($visited[$position_nexts[0]][$position_nexts[1]]) === true) {
			if ($visited[$position_nexts[0]][$position_nexts[1]] >= $energy_next) {
				continue;
			}
		}

		$position_energies[] = [
			'position' => $position_nexts,
			'energy' => $energy_next
		];
	}
}

echo 'No' . PHP_EOL;






























