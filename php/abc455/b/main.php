<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
for($i = 0; $i < $h; $i++) {
    $ss = str_split(trim(fgets(STDIN)));
    $grids[] = $ss;
}
//print_r($grids);

$ans = 0;
for($i_start = 0; $i_start < $h; $i_start++) {
    for($i_end = $i_start; $i_end < $h; $i_end++) {
        for($j_start = 0; $j_start < $w; $j_start++) {
            for ($j_end = $j_start; $j_end < $w; $j_end++) {
                $areas = [];
                $k = 0;
                for($i = $i_start; $i <= $i_end; $i++) {
                    $l = 0;
                    for($j = $j_start; $j <= $j_end; $j++) {
                        $areas[$k][$l] = $grids[$i][$j];
                        $l++;
                    }
                    $k++;
                }
//                $area_tmps = rotate90($areas);
//                $area_tmps = rotate90($area_tmps);
                $is_match = true;
                $area_h = count($areas);
                for($i = 0; $i < $area_h; $i++) {
                    $area_w = count($areas[$i]);
                    for ($j = 0; $j < $area_w; $j++) {
                        if($areas[$i][$j] !== $areas[$area_h - $i - 1][$area_w - $j - 1]) {
                            $is_match = false;
                            break 2;
                        }
                    }
                }
                if($is_match === true) {
                    $ans++;
                }
            }
        }
    }
}
echo $ans . PHP_EOL;

function rotate90($array) {
    $n = count($array);
    $m = count($array[0]);
    for($i = 0; $i < $n; $i++) {
        for($j = 0; $j < $m; $j++) {
            $results[$i][$j] = $array[$m - $j - 1][$i];
            // 右に90度回転は上下逆にして転置
        }
    }
    return $results;
}
