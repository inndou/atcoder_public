<?php

/*
 * 4000点を目指す
 */

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$xys = [];
while ($stdin = trim(fgets(STDIN))) {
	$xys[] = array_map('intval', explode(' ', $stdin));
}

// 局所探索法
$ans_routes = localSearch($xys);


// 貪欲法
//$ans_routes = greedyAlgorithm($xys);

// 最後の1はスコア・出力の段階で追加する
[$dist, $score] = calculateScore($ans_routes);
echo $dist . PHP_EOL;
echo $score . PHP_EOL;
//outputAns($ans_routes);



function calculateScore($ans_routes): array {
	array_push($ans_routes, $ans_routes[0]); // 最後に戻るために追加(indexは考慮しなくてok)

	$dist = 0;
	$ans_count = 0;
	foreach ($ans_routes as $ans_route_cur_index => $ans_routes_curs) {
		if($ans_count == 0) {
			$ans_route_pres = $ans_routes_curs;
			$ans_count++;
			continue;
		}
		[$x1, $y1] = $ans_route_pres;
		[$x2, $y2] = $ans_routes_curs;
		$dist += sqrt(pow($x2 - $x1, 2) + pow($y2 - $y1, 2));
		$ans_route_pres = $ans_routes_curs;
		$ans_count++;
	}

	if($dist == 0) {
		$hoge = '';
	}
	$score = pow(10, 6) / $dist * 50;

	return [$dist, $score];
}




function localSearch($xys): array {
	$score_max = PHP_INT_MIN;
	for ($i = 0; $i < 10000; $i++) {
		$tmp1 = random_int(0, count($xys));
		$tmp2 = random_int(0, count($xys));
		if ($tmp1 > $tmp2) {
			$start = $tmp2;
			$end = $tmp1;
		} else {
			$start = $tmp1;
			$end = $tmp2;
		}

		if ($start === $end) {
			continue;
		}

		$array_prefixes = array_slice($xys, 0, $start);
		$array_middles = array_slice($xys, $start, $end - $start);
		$array_suffix = array_slice($xys, $end, count($xys));

		$test_routes = array_merge(
			$array_prefixes,
			array_reverse($array_middles),
			$array_suffix,
		);

		[$dist, $score] = calculateScore($test_routes);
		// 焼きなまし法
		// ループが進むほど温度が下がる
		$temperature = 30.0 - 28.0 * $i / 10000;
		// スコアがよくなる場合、1
		// スコアが悪くなる場合、exp(-スコアの差 / 温度)の確率で受け入れる
		$probability = exp((min(0, $score_max - $score) / $temperature));
		if ((random_int(0, getrandmax()) / getrandmax()) > $probability) {
//		// 局所探索法
//		if ($score > $score_max) {
			$xys = $test_routes;
			$score_max = max($score_max, $score);
		}
	}

	return $xys;
}




function outputAns($ans_routes): void {
	foreach ($ans_routes as $ans_route_index => $ans_routes_values) {
		echo ($ans_route_index + 1) . PHP_EOL;
	}

	echo '1' . PHP_EOL; // 最後に戻る
}









































function greedyAlgorithm($xys): array {
	$visiteds = [0];
	$xy_pres = $xys[0];
	$xy_pre_index = 0;
	$xy_total = count($xys);
	$xy_count = 0;
	$ans_routes = [];
	while (true){
		[$x1, $y1] = $xy_pres;

		// 初回も共通化するためにここに配置
		// 記録
		$ans_routes[$xy_pre_index] = $xy_pres;

		if($xy_count == $xy_total) {
			break;
		}

		$dist_min = PHP_INT_MAX;
		foreach ($xys as $key => $xys_values) {
			if(in_array($key, $visiteds, true) === true) {
				continue;
			}
			[$x2, $y2] = $xys_values;
			$dist = pow($x2 - $x1, 2) + pow($y2 - $y1, 2);
			if($dist <= $dist_min) { // すべてを巡回できるように<=
				$dist_min = pow($x2 - $x1, 2) + pow($y2 - $y1, 2);
				$xy_pres = $xys_values;
				$xy_pre_index = $key;
			}
		}

		$ans_routes[$xy_pre_index] = $xy_pres;
		$visiteds[] = $xy_pre_index;
		$xy_count++;
	}

	return $ans_routes;
}
