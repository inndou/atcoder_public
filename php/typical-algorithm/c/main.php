<?php


[$n] = fscanf(STDIN, "%d");
$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$as[] = explode(' ', $stdin);
}

$n_all = 1 << $n;

// グループが重複しているか
function hasDuplicate($i_bit, $i) {
	if (($i_bit & (1 << $i)) > 0) {
		return true;
	}
	return false;
}

$costs = array_fill(0, $n_all, array_fill(0, $n, PHP_INT_MAX));
$costs[0][0] = 0;

for($i_bit = 0; $i_bit < $n_all; $i_bit++) { // 前回の合計のbitmask
	// 0から開始
	for($j = 0; $j < $n; $j++) { // 探索元
		for($k = 0; $k < $n; $k++) { // 探索先
			// 探索済み 又は 同じ都市
			if(hasDuplicate($i_bit, $k) || $k === $j) {
				continue;
			}

			// 追加
			$costs[$i_bit | 1 << $k][$k] = min(
				$costs[$i_bit | 1 << $k][$k],
				$costs[$i_bit][$j] + $as[$j][$k]
			);
		}
	}
}

// 0に戻ってきた値
echo $costs[$n_all - 1][0] . PHP_EOL;
