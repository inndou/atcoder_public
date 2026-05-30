<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $k] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $h; $i++) {
    $ss[] = str_split(trim(fgets(STDIN)));
}

// TODO memo
$cums = array_fill(0, $h + 1, array_fill(0, $w + 1, 0));
for ($i = 1; $i <= $h; $i++) {
    for ($j = 1; $j <= $w; $j++) {
        $cums[$i][$j] = $cums[$i - 1][$j] + $cums[$i][$j - 1] - $cums[$i - 1][$j - 1] + $ss[$i - 1][$j - 1];
    }
}

$ans = 0;
for ($start = 1; $start <= $h; $start++) {
    for ($length = 0; $length <= $h - $start; $length++) {
        $j = 1;
        for($i = 1; $i <= $w; $i++) {
            while($j <= $w && $cums[$start + $length][$j] - $cums[$start + $length][$i - 1] - $cums[$start - 1][$j] + $cums[$start - 1][$i - 1] <= $k) {
                if ($cums[$start + $length][$j] - $cums[$start + $length][$i - 1] - $cums[$start - 1][$j] + $cums[$start - 1][$i - 1] === $k) {
                    $ans++;
                }
                $j++;
            }

            if ($j <= $w && $cums[$start + $length][$j] - $cums[$start + $length][$i - 1] - $cums[$start - 1][$j] + $cums[$start - 1][$i - 1] === $k) {
                $ans++;
            }

            if ($j <= $i) {
                // 開始と完了が同じ場合は完了を進める
                $j += 1;
            }
        }
    }
}

echo $ans . PHP_EOL;

// 2次元尺取り
