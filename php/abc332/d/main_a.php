<?php
[$h, $w] = fscanf(STDIN, "%d %d");
$map_as = [];
for($i = 0; $i < $h; $i++){
	$map_as[] = explode(' ', trim(fgets(STDIN)));
}
$map_bs = [];
for($j = 0; $j < $h; $j++){
	$map_bs[] = explode(' ', trim(fgets(STDIN)));
}

// 垂直で揃える
$map_v_as = [];
foreach ($map_as as $map_a_values) {
	foreach ($map_a_values as $key => $map_a_value) {
		if(isset($map_v_as[$key]) === false) {
			$map_v_as[$key] = [$map_a_value];
		} else {
			$map_v_as[$key][] = $map_a_value;
		}
	}
}

$map_v_bs = [];
foreach ($map_bs as $map_b_values) {
	foreach ($map_b_values as $key => $map_b_value) {
		if(isset($map_v_bs[$key]) === false) {
			$map_v_bs[$key] = [$map_b_value];
		} else {
			$map_v_bs[$key][] = $map_b_value;
		}
	}
}



// 水平・垂直で揃える
$map_dists = [];
foreach (['v', 'h'] as $vh_char) {
	foreach (['a', 'b'] as $ab_char) {
		if($vh_char === 'v') {
			if ($ab_char === 'a') {
				$map_tmps = $map_v_as;
			} else {
				$map_tmps = $map_v_bs;
			}
			$size_max = $w;
		} else {
			if ($ab_char === 'a') {
				$map_tmps = $map_as;
			} else {
				$map_tmps = $map_bs;
			}
			$size_max = $h;
		}
		$map_dist_tmps = [];
		for ($i = 0; $i < $size_max; $i++) {
			sort($map_tmps[$i]);
			if (isset($map_dist_tmps[implode(':', $map_tmps[$i])]) === true) {
				$map_dist_tmps[implode(':', $map_tmps[$i])]++;
			} else {
				$map_dist_tmps[implode(':', $map_tmps[$i])] = 1;
			}
		}
		$map_dists["{$vh_char}:{$ab_char}"] = $map_dist_tmps;
	}
}

// 一致する行で確認
foreach (['v', 'h'] as $vh_char) {
	foreach ($map_dists["{$vh_char}:a"] as $key => $value) {
		if (isset($map_dists["{$vh_char}:b"][$key]) === false) {
			echo '-1' . PHP_EOL;
			exit;
		} else {
			$map_dists["{$vh_char}:b"][$key] = $map_dists["{$vh_char}:b"][$key] - $value;
			if($map_dists["{$vh_char}:b"][$key] < 0) {
				echo '-1' . PHP_EOL;
				exit;
			}
		}
	}
}

$ans = 0;

// 並び替えの回数で確認
foreach (['v', 'h'] as $vh_char) {
	foreach ($map_dists["{$vh_char}:a"] as $a_key => $a_value) {
//		$count = 0;
		foreach ($map_dists["{$vh_char}:b"] as $b_key => $b_value) {
			if ($a_key === $b_key) { // 一致するキーがあった場合
				unset($map_dists["{$vh_char}:b"][$b_key]); // TODO ループ内では再度使用しないでキーを詰める
				break;
			} else { // 一致するキーがなかった場合
				$ans++;
			}
		}
	}
}

// 線対象の場合を除外
if($ans === 0) {
	for ($i = 0; $i < $h; $i++) {
		for ($j = 0; $j < $w; $j++) {
			if ($map_as[$i][$j] !== $map_bs[$i][$j]) {
				echo factorial($h - 1) . PHP_EOL;
				exit;
			}
		}
	}
}


echo $ans . PHP_EOL;























































