<?php

[$n, $w] = fscanf(STDIN, "%d %d");
$v = pow(10, 3);
$wvs = [];
while ($sdtin = trim(fgets(STDIN))) {
	$wvs[] = explode(" ", $sdtin);
}

$key_value_weights = array_fill(0, $n + 1, array_fill(0, $v + 1, PHP_INT_MAX));
$key_value_weights[0][0] = 0;


for($i = 1; $i <= $n; $i++) {

	$weight_add_cur = $wvs[$i - 1][0];
	$value_add_cur = $wvs[$i - 1][1];

	for($value_total_cur = 0; $value_total_cur <= $v; $value_total_cur++) { // 今回の合計の重さ
		// 追加
		if(
			$value_total_cur - $value_add_cur >= 0
			&& $key_value_weights[$i - 1][$value_total_cur - $value_add_cur] + $weight_add_cur <= $w
		){
//		if($value_total_cur - $wright_add_cur >= 0) {
			$key_value_weights[$i][$value_total_cur] = min(
				$key_value_weights[$i][$value_total_cur],
				$key_value_weights[$i - 1][$value_total_cur - $value_add_cur] + $weight_add_cur
			);
		}

		// 追加なし
		$key_value_weights[$i][$value_total_cur] = min(
			$key_value_weights[$i][$value_total_cur],
			$key_value_weights[$i - 1][$value_total_cur]
		);
	}
}

asort($key_value_weights[$n]);
$ans = 0;
foreach($key_value_weights[$n] as $key => $value) {
	if($value === PHP_INT_MAX) {
		break;
	}
	$ans = $key;
}
echo $ans . PHP_EOL;



























