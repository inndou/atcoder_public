<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_found = false;
$b_found = false;
$c_found = false;
for($i = 0; $i < $n; $i++) {
    $char = $s[$i];
    if($char === 'A') {
        $a_found = true;
    } else if($char === 'B') {
        $b_found = true;
    } else if($char === 'C') {
        $c_found = true;
    }
    if($a_found && $b_found && $c_found) {
        break;
    }
}
$s = substr($s, $i + 1);
$a_found = false;
$b_found = false;
$c_found = false;
for($i = strlen($s) - 1; $i >= 0; $i--) {
    $char = $s[$i];
    if($char === 'A') {
        $a_found = true;
    } else if($char === 'B') {
        $b_found = true;
    } else if($char === 'C') {
        $c_found = true;
    }
    if($a_found && $b_found && $c_found) {
        break;
    }
}
$s = substr($s, 0, $i);

$s_len = strlen($s);
$a_cums = array_fill(0, $s_len + 1, 0);
$b_cums = array_fill(0, $s_len + 1, 0);
$c_cums = array_fill(0, $s_len + 1, 0);
for($i = 1; $i <= $s_len; $i++) {
    $a_cums[$i] = $s[$i - 1] === 'A'? $a_cums[$i - 1] + 1 : $a_cums[$i - 1];
    $b_cums[$i] = $s[$i - 1] === 'B'? $b_cums[$i - 1] + 1 : $b_cums[$i - 1];
    $c_cums[$i] = $s[$i - 1] === 'C'? $c_cums[$i - 1] + 1 : $c_cums[$i - 1];
}

//print_r($a_cums);
//print_r($b_cums);
//print_r($c_cums);

$ans = 0;
for($i = 0; $i < $s_len; $i++) {
    $ok = -1;
    $ng = $s_len + 1;
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if(isOk($a_cums, $b_cums, $c_cums, $i, $mid) === true) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    if($ng === $s_len + 1) continue;
    $ans += $s_len - $ng + 1;
}
echo $ans . PHP_EOL;

function isOk($a_cums, $b_cums, $c_cums, $i, $mid) {
    if(
        ($a_cums[$mid] - $a_cums[$i] >= 1)
        && ($b_cums[$mid] - $b_cums[$i] >= 1)
        && ($c_cums[$mid] - $c_cums[$i] >= 1)
    ) {
        return false;
    }
    return true;
}



