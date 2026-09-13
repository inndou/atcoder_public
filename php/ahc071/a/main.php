<?php


/*
 * $w = 60
 * $h = 40
 * $k = 120
 */


//[$n] = fscanf(STDIN, "%d");
[$w, $h, $k] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$walls = array_fill(0, $h, array_fill(0, $w, true));
$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));

for($i = 0; $i < $k; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $walls[$b][$a] = false;
}

$height_maxes = array_fill(0, $w, 0);
for($i = 0; $i < $w; $i++) {
    for($j = 0; $j < $h; $j++) {
        if($walls[$j][$i] === true) continue;
        $height_maxes[$i] = max($height_maxes[$i], $j + 1);
    }
}

$blocks = array_fill(0, $h, array_fill(0, $w, 0));
for($i = 0; $i < $w; $i++) {
    for($j = 0; $j < $height_maxes[$i]; $j++) {
        $blocks[$j][$i] = 1;
    }
}

// $block[$h][$w]
for($i = 0; $i < $h; $i++) {
    $end = 0;
    for($start = 0; $start < $w; $start++) {
        while ($end < $w && $blocks[$i][$end] > 0 && $end - $start < 9) {
            $end++;
        }

        if($end <= $start) {
            $end = $start + 1;
        } else {
            $length = $end - $start;

            if($length <= 2) {
                continue;
            } else if($length <= 4) {
                $start_next = $start + 3;
                for($j = $start; $j < $start_next; $j++) {
                    $blocks[$i][$j] = 0;
                }
                $blocks[$i][$start + 1] = 3;
            } else if($length <= 6) {
                $start_next = $start + 5;
                for($j = $start; $j < $start_next; $j++) {
                    $blocks[$i][$j] = 0;
                }
                $blocks[$i][$start + 2] = 5;
            } else if($length <= 8) {
                $start_next = $start + 7;
                for($j = $start; $j < $start_next; $j++) {
                    $blocks[$i][$j] = 0;
                }
                $blocks[$i][$start + 3] = 7;
            } else {
                $start_next = $start + 9;
                for($j = $start; $j < $start_next; $j++) {
                    $blocks[$i][$j] = 0;
                }
                $blocks[$i][$start + 4] = 9;
            }
            $start = $start_next - 1;
            $end = $start + 1;
        }
    }
}

// $block[$h][$w]
for($i = 0; $i < $w; $i++) {
    for ($j = 0; $j < $h; $j++) {
        if($j < $h - 1 && $blocks[$j][$i] > 0) {
            $wing = intdiv($blocks[$j][$i], 2);
            // この行 - 穴
            $reduce = PHP_INT_MAX;
            for($k = $i - $wing; $k < $i + $wing + 1; $k++) {
                if($walls[$j][$k] === false) { // 穴
                    $min = min($k - $i + $wing, $i + $wing - $k);
                    $reduce = min($reduce, $min);
                }
            }
            // 一つ上の行 - 中央
            for($k = $i - $wing; $k < $i + $wing + 1; $k++) {
                if($blocks[$j + 1][$k] > 0) { // 中央
                    $min = min($k - $i + $wing, $i + $wing - $k);
                    $reduce = min($reduce, $min);
                }
            }
            if($reduce !== PHP_INT_MAX && $reduce > 0) {
                $blocks[$j][$i] -= $reduce * 2;
                if($blocks[$j][$i] <= 1) {
                    $blocks[$j][$i] = 1;
                }
            }
        }
    }
}




// $block[$h][$w]
$m = 0;
$outputs = [];
for($i = 0; $i < $w; $i++) {
    for($j = 0; $j < $h; $j++) {
        if($blocks[$j][$i] === 0) continue;
        if($blocks[$j][$i] === 1) {
            $pos = $i;
        } else if($blocks[$j][$i] === 3) {
            $pos = $i - 1;
        } else if($blocks[$j][$i] === 5) {
            $pos = $i - 2;
        } else if($blocks[$j][$i] === 7) {
            $pos = $i - 3;
        } else {
            $pos = $i - 4;
        }
        $outputs[] = [$pos, $j, $blocks[$j][$i]];
        $m++;
    }
}





echo $m . PHP_EOL;
for($i = 0; $i < count($outputs); $i++) {
    echo implode(' ', $outputs[$i]) . PHP_EOL;
}



