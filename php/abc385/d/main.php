<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $sx, $sy] = fscanf(STDIN, "%d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));


$x_ys = [];
$y_xs = [];
for($i = 0; $i < $n; $i++) {
    [$x, $y] = fscanf(STDIN, "%d %d");
    $x_ys[$x - 1][] = $y - 1;
    $y_xs[$y - 1][] = $x - 1;
}

foreach($x_ys as $x => $ys) {
    sort($ys);
    $x_ys[$x] = $ys;
}
foreach ($y_xs as $y => $xs) {
    sort($xs);
    $y_xs[$y] = $xs;
}

[$y_pre, $x_pre] = [$sy - 1, $sx - 1]; // 縦, 横
$visited = [];
$ans = 0;
for($i = 0; $i < $m; $i++) {
    [$d, $c] = fscanf(STDIN, "%s %d");

    if($d === 'U') {
        $y_cur = $y_pre + $c;
        if(isset($x_ys[$x_pre]) === true) {
            [$a, $b] = [$y_cur, $y_pre];
            if($a > $b) { // bが大きい
                [$a, $b] = [$b, $a];
            }
            $key = $x_pre;
            $values = $x_ys[$key];
            $a_key = bs($values, $a - 1);
            $b_key = bs($values, $b);
            countHouse($a_key, $b_key, $key, $values, 'x', $visited, $ans);
        }
        $y_pre = $y_cur;
    } else if($d === 'D') {
        $y_cur = $y_pre - $c;
        if(isset($x_ys[$x_pre]) === true) {
            [$a, $b] = [$y_cur, $y_pre];
            if($a > $b) { // bが大きい
                [$a, $b] = [$b, $a];
            }
            $key = $x_pre;
            $values = $x_ys[$key];
            $a_key = bs($values, $a - 1);
            $b_key = bs($values, $b);
            countHouse($a_key, $b_key, $key, $values, 'x', $visited, $ans);
        }
        $y_pre = $y_cur;
    } else if($d === 'L') {
        $x_cur = $x_pre - $c;
        if(isset($y_xs[$y_pre]) === true) {
            [$a, $b] = [$x_cur, $x_pre];
            if($a > $b) { // bが大きい
                [$a, $b] = [$b, $a];
            }
            $key = $y_pre;
            $values = $y_xs[$key];
            $a_key = bs($values, $a - 1);
            $b_key = bs($values, $b);
            countHouse($a_key, $b_key, $key, $values, 'y', $visited, $ans);
        }
        $x_pre = $x_cur;
    } else if($d === 'R') {
        $x_cur = $x_pre + $c;
        if(isset($y_xs[$y_pre]) === true) {
            [$a, $b] = [$x_cur, $x_pre];
            if($a > $b) { // bが大きい
                [$a, $b] = [$b, $a];
            }
            $key = $y_pre;
            $values = $y_xs[$key];
            $a_key = bs($values, $a - 1);
            $b_key = bs($values, $b);
            countHouse($a_key, $b_key, $key, $values, 'y', $visited, $ans);
        }
        $x_pre = $x_cur;
    }

}

$x_pre++;
$y_pre++;
echo $x_pre . ' ' . $y_pre . ' ' . $ans . PHP_EOL;

function countHouse($start, $end, $key, $values, $key_type, &$visited, &$ans)
{
    $key_tmp = $key;
    for($i = max(0, $start); $i <= $end; $i++) {
        $key = $key_tmp;
        $value = $values[$i];
        if($key_type === 'x') {
            [$key, $value] = [$value, $key];
        }
        if(isset($visited["{$key}:{$value}"]) === false) {
            $ans++;
        }
        $visited["{$key}:{$value}"] = true;
    }
}


function bs(&$array, $xy, $need_equal = false)
{
    $ok = -1;
    $ng = count($array);
    while(abs($ok - $ng) > 1) {
        $mid = intdiv($ok + $ng, 2);
        if($array[$mid] <= $xy) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    return $ok;
}










