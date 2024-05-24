
<?php

[$n] = fscanf(STDIN, "%d");

$maps = [];
for($i = 0; $i < $n -1; $i++) {
	$values = array_fill(0, $i + 1, 0);
	$values = array_merge($values, explode(" ", trim(fgets(STDIN))));
	$maps[] = $values; // TODO 0をダミーとしていれる
}


// 集合としてあり得るものの個数。pow(2, $N) でも同じ
$bit_max = 1 << $n;

// happy[$n]:$n で表現される集合をグループにしたときの幸福度
$happy = array_fill(0, $bit_max, 0);

// $n で表現される集合に要素 $i が含まれるかを判定して True/False を返す関数
function has_bit($n, $i) {
	return ($n & (1 << $i)) > 0;
}

// happy の値を前もって計算する
for ($b = 0; $b < $bit_max; $b++) {
	for ($i = 0; $i < $n; $i++) {
		for ($j = $i + 1; $j < $n; $j++) {
			if (has_bit($b, $i) && has_bit($b, $j)) {
				$happy[$b] += $maps[$i][$j];
			}
		}
	}
}

// 答えの値。非常に小さい値で初期化して、max で更新する
$ans = -PHP_INT_MAX;

for ($b1 = 0; $b1 < $bit_max; $b1++) {
	for ($b2 = 0; $b2 < $bit_max; $b2++) {
		// $n1 と $n2 で重複があれば無視する
		if ($b1 & $b2 > 0) {
			continue;
		}

		// $n3 を補集合として求めて答えを更新する
		$n3 = $bit_max - 1 - ($b1 | $b2);
		$ans = max($ans, $happy[$b1] + $happy[$b2] + $happy[$n3]);
	}
}

echo $ans . PHP_EOL;