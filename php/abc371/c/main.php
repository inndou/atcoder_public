<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$mg] = fscanf(STDIN, "%d");
$uvs = [];
for ($i = 0; $i < $mg; $i++) {
    [$u, $v] = array_map('intval', explode(' ',trim(fgets(STDIN))));
    $u--;
    $v--;
//    $uvs[$u][] = $v;
    $uvs[] = [$u, $v];
}
[$mh] = fscanf(STDIN, "%d");
$abs_tmps = [];
for ($i = 0; $i < $mh; $i++) {
    [$a, $b] = array_map('intval', explode(' ',trim(fgets(STDIN))));
    $a--;
    $b--;
    $abs_tmps[$a][$b] = true;
    $abs_tmps[$b][$a] = true;
//    $abs[] = [$a, $b];
}
$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$as[] = array_map('intval', explode(' ', $stdin));
}

$permutations = generateAllPermutationStrs(implode(range(0, $n - 1)));
$ans_min = PHP_INT_MAX;
foreach ($permutations as $permutation_values) {
    $abs = $abs_tmps;
    $mh_to_mg_converters = str_split($permutation_values);
    $mg_to_mh_converters = array_flip($mh_to_mg_converters);

//var_dump($uvs);
    $exist = 0;
    $not_exist = 0;
    $pairs = [];
    $uv_tmps = $uvs;
    foreach ($uvs as $key => [$u, $v]) {
        if (isset($abs[$mh_to_mg_converters[$u]])) {
            if (isset($abs[$mh_to_mg_converters[$u]][$mh_to_mg_converters[$v]])) {
                $exist++;
                unset($abs[$mh_to_mg_converters[$u]][$mh_to_mg_converters[$v]]);
                unset($abs[$mh_to_mg_converters[$v]][$mh_to_mg_converters[$u]]);
            } else {
                $not_exist++;
                $pairs[] = [$mh_to_mg_converters[$u], $mh_to_mg_converters[$v]];
            }
        } else {
            $not_exist++;
            $pairs[] = [$mh_to_mg_converters[$u], $mh_to_mg_converters[$v]];
        }
    }

    $ab_set = [];
    foreach ($abs as $a => $bs) {
        foreach ($bs as $b => $bool) {
            [$x, $y] = [$a, $b];
            if ($x < $y) [$x, $y] = [$y, $x];
            if (isset($ab_set["{$x}:{$y}"])) continue;
            $pairs[] = [$a, $b];
            $ab_set["{$x}:{$y}"] = true;
        }
    }

    $ans = 0;
    foreach ($pairs as [$x, $y]) {
        if ($x > $y) {
            [$x, $y] = [$y, $x];
        }
        $ans += $as[$x][$y - $x - 1];
    }
    $ans_min = min($ans_min, $ans);
}

echo $ans_min . PHP_EOL;


function generateAllPermutations(string $text): array {
    global $memo;

    $text_length = strlen($text);

    // 再起完了条件
    if(isset($memo[$text])) {
        return $memo[$text];
    }
    if ($text_length < 2) {
        return [$text];
    }

    $permutations = [];
    for ($i = 0; $i < $text_length; $i++) {
        $char = $text[$i]; // 1文字選択
        $remain_char = substr($text, 0, $i) . substr($text, $i + 1); // 残りの文字列

        $all_permutations = generateAllPermutationStrs($remain_char);
        $memo[$remain_char] = $all_permutations;
        foreach ($all_permutations as $permutation) {
            $permutations[] = $char . $permutation;
        }
    }

    return $permutations;
}


//[$m_g] = fscanf(STDIN, "%d");
//$map_gs = [];
//for($i = 0; $i < $m_g; $i++) {
//	$vvs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//	[$v1, $v2] = $vvs;
//	if($v1 < $v2) {
//		$map_gs[$v1][] = $v2;
//	} else {
//		$map_gs[$v2][] = $v1;
//	}
//}
//
//
//[$m_h] = fscanf(STDIN, "%d");
//$map_hs = [];
//for($i = 0; $i < $m_h; $i++) {
//	$vvs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//	[$v1, $v2] = $vvs;
//	if($v1 < $v2) {
//		$map_hs[$v1][] = $v2;
//	} else {
//		$map_hs[$v2][] = $v1;
//	}
//}
//
//// 最小全域木
//
//$as = [];
//$k = 0;
//while ($stdin = trim(fgets(STDIN))) {
//	$tmp = array_map('intval', explode(' ', $stdin));
//	$as[] = array_merge(array_fill(0, $k, 0), $tmp);
//	$k++;
//}
//
//$ans = 0;
//foreach ($map_gs as $key => $map_g_values) {
//	if(isset($map_hs[$key]) === true) {
//		foreach ($map_g_values as $map_g_value) {
//			if(isset($map_hs[$key][$map_g_value]) === false) {
//				$ans += $as[$key - 1][$map_g_value - 1];
//			}
//		}
//	} else {
//		foreach ($map_g_values as $map_g_value) {
//			$ans += $as[$key - 1][$map_g_value - 2];
//		}
//	}
//}
//
//echo $ans . PHP_EOL;


































