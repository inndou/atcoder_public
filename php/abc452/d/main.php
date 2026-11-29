<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");

$s_len = strlen($s);
$char_pos = [];
for($i = 0; $i < $s_len; $i++) {
    $char_pos[$s[$i]] ??= [];
    $char_pos[$s[$i]][] = $i;
}

$total = $s_len * ($s_len + 1);
$t_len = strlen($t);
$start_pos_pre = -1;
if(isset($char_pos[$t[0]]) === false) {
    echo $total / 2 . PHP_EOL;
    return;
}
$ans = 0;
foreach ($char_pos[$t[0]] as $start_pos) {
    $value = calc($start_pos, 1, $start_pos);

    $ans += $value * ($start_pos - $start_pos_pre);
    $start_pos_pre = $start_pos;
}

echo intdiv($total - $ans * 2, 2) . PHP_EOL;

function calc(int $pos, int $depth, int $start_pos): int {
    global $char_pos, $t, $t_len, $s_len;
    if($depth === $t_len) {
        return $s_len - $pos;
    }
    if (isset($char_pos[$t[$depth]]) === false) {
        return 0;
    }

    $index = bisect_left($char_pos[$t[$depth]], $pos + 1);
    if(isset($char_pos[$t[$depth]][$index]) === false) {
        return 0;
    }
    $pos_cur = $char_pos[$t[$depth]][$index];
    return calc($pos_cur, $depth + 1, $start_pos);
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

