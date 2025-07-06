<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

//var_dump($maps);


$ys = [1, 0, -1, 0];
$xs = [0, -1, 0 ,1];

$visited = array_fill(0, $h, array_fill(0, $w, false));

search(0, 0, 's');

echo 'No' . PHP_EOL;

function search(int $y, int $x, string $char_prev) { // TODO 配列のコピー
	global $dps, $nest_nums, $adjacent_ys, $adjacent_xs, $h, $w;

	// 再帰完了条件
	if($y === $h - 1 && $x === $w - 1) {
		echo 'Yes' . PHP_EOL;
		exit;
	}

	// 探索
	for($i = 0; $i < 4; $i++) {
		$y_neighbor = $y + $adjacent_ys[$i];
		$x_neighbor = $x + $adjacent_xs[$i];

		// 範囲外
		if($y_neighbor < 0 || $x_neighbor < 0 || $y_neighbor >= $h || $x_neighbor >= $w) {
			continue;
		}

		$char_cur = $dps[$y_neighbor][$x_neighbor];

		if (
			($char_prev === 's' && $char_cur === 'n')
			|| ($char_prev === 'n' && $char_cur === 'u')
			|| ($char_prev === 'u' && $char_cur === 'k')
			|| ($char_prev === 'k' && $char_cur === 'e')
			|| ($char_prev === 'e' && $char_cur === 's')
		) {
			// pass
		} else {
			continue;
		}

		// 探索済み
		if($nest_nums[$y_neighbor][$x_neighbor] === true) { // グローバルなバックトラック
			return;
		}

		$nest_nums[$y_neighbor][$x_neighbor] = true;

		search($y_neighbor, $x_neighbor, $char_cur);
	}
}




















