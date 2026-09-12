<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $s, $l] = fscanf(STDIN, "%d %d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_cums = array_fill(0, $n, 0);
for($i = 1; $i < $n; $i++)  {
    $a_cums[$i] = $a_cums[$i - 1] + $as[$i - 1];
}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    if($i < $s) {
        $left = $a_cums[$s - 1] - $a_cums[$i];
        $start = $a_cums[$s - 1];
        $right = $l - $left * 2;
        if ($right > 0) { // 右にあり
            $value = $start + $right;
            $pos = bisect_right($a_cums, $value);
            $ans = max($ans, $pos - $i);
        } else {
            if ($left <= $l) {
                $ans = max($ans, $s - $i);
            }
        }
    } else if($i >= $s) {
        $right = $a_cums[$i] - $a_cums[$s - 1];
        $start = $a_cums[$s - 1];
        $left = $l - $right * 2;
        if ($left > 0) { // 右にあり
            $value = $start - $left;
            $pos = bisect_left($a_cums, $value);
            $ans = max($ans, $i - $pos + 1);
        } else {
            if ($right <= $l) {
                $ans = max($ans, $i - $s);
            }
        }

    }
}

echo $ans . PHP_EOL;

function bisect_right(array $as, int $target):int {
    $ok = -1;
    $ng = count($as);

    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($as[$mid] <= $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $ok++;
    return $ok;
}

function bisect_left(array $as, int $target):int {
    $ok = -1;
    $ng = count($as);

    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($as[$mid] < $target) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $ok++;
    return $ok;
}