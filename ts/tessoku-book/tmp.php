<?php
/**
 * Created by IntelliJ IDEA.
 * User: naniw
 * Date: 2025/01/2025/01/28
 * Time: 04:16
 */

$dists = array_fill(0, $h + 1, array_fill(0, $w + 1, 0));
for($i = 0; $i < $n; $i++) {
    $dists[$a][$b]++;
    $dists[$a][$d + 1]--;
    $dists[$c + 1][$b]--;
    $dists[$c + 1][$d + 1]++;
}

// 復元
for($i = 1; $i <= $h; $i++) {
    for($j = 1; $j <= $w; $j++) {
        $dists[$i][$j] += $dists[$i][$j - 1] + $dists[$i - 1][$j] - $dists[$i - 1][$j - 1];
    }
}

