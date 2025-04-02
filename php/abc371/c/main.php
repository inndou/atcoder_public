<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$m_g] = fscanf(STDIN, "%d");
$map_gs = [];
for($i = 0; $i < $m_g; $i++) {
	$vvs = array_map('intval', explode(' ', trim(fgets(STDIN))));
	[$v1, $v2] = $vvs;
	if($v1 < $v2) {
		$map_gs[$v1][] = $v2;
	} else {
		$map_gs[$v2][] = $v1;
	}
}


[$m_h] = fscanf(STDIN, "%d");
$map_hs = [];
for($i = 0; $i < $m_h; $i++) {
	$vvs = array_map('intval', explode(' ', trim(fgets(STDIN))));
	[$v1, $v2] = $vvs;
	if($v1 < $v2) {
		$map_hs[$v1][] = $v2;
	} else {
		$map_hs[$v2][] = $v1;
	}
}

// 最小全域木

$as = [];
$k = 0;
while ($stdin = trim(fgets(STDIN))) {
	$tmp = array_map('intval', explode(' ', $stdin));
	$as[] = array_merge(array_fill(0, $k, 0), $tmp);
	$k++;
}

$ans = 0;
foreach ($map_gs as $key => $map_g_values) {
	if(isset($map_hs[$key]) === true) {
		foreach ($map_g_values as $map_g_value) {
			if(isset($map_hs[$key][$map_g_value]) === false) {
				$ans += $as[$key - 1][$map_g_value - 1];
			}
		}
	} else {
		foreach ($map_g_values as $map_g_value) {
			$ans += $as[$key - 1][$map_g_value - 2];
		}
	}
}

echo $ans . PHP_EOL;


































