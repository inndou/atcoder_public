<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$is_match = true;
for($i = 0; $i < $n; $i++) {
    if($as[$i] !== $bs[$i]) {
        $is_match = false;
    }
}

if($is_match === true) {
    echo 'Yes' . PHP_EOL;
    exit;
}

$as_sorted = $as;
$bs_sorted = $bs;
sort($as_sorted);
sort($bs_sorted);

// 全部同じ
for($i = 0; $i < $n; $i++) {
    if($as_sorted[$i] !== $bs_sorted[$i]) {
        echo 'No' . PHP_EOL;
        exit;
    }
}

if(left($as, $bs) === 'Yes' || right($as, $bs) === 'Yes') {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}

function left(array $as, array $bs) {
    global $n;
    $a_count = 0;
    $b_count = 0;
    for ($i = 0; $i < $n; $i++) {
        if ($i + $a_count >= $n || $i + $b_count >= $n) {

        } else {
            if ($as[$i + $a_count] === $bs[$i + $b_count]) {

            } else {
                if ($a_count === 0 && $b_count === 0) {
                    $a_count++;
                    if ($as[$i + $a_count] === $bs[$i + $b_count]) {

                    } else {
                        return 'No';
                    }
                } else if ($a_count === 1 && $b_count === 0) {
                    $b_count++;
                    if ($as[$i + $a_count] === $bs[$i + $b_count]) {

                    } else {
                        return 'No';
                    }
                } else {
                    return 'No';
                }
            }
        }
    }
    return 'Yes';
}


// right
function right(array $as, array $bs) {
    global $n;
    $a_count = 0;
    $b_count = 0;
    for ($i = $n - 1; $i >= 0; $i--) {
        if ($i - $a_count <= -1 || $i - $b_count <= -1) {

        } else {
            if ($as[$i - $a_count] === $bs[$i - $b_count]) {

            } else {
                if ($a_count === 0 && $b_count === 0) {
                    $a_count++;
                    if ($as[$i - $a_count] === $bs[$i - $b_count]) {

                    } else {
                        return 'No';
                    }
                } else if ($a_count === 1 && $b_count === 0) {
                    $b_count++;
                    if ($as[$i - $a_count] === $bs[$i - $b_count]) {

                    } else {
                        return 'No';
                        exit;
                    }
                } else {
                    return 'No';
                }
            }
        }
    }
    return 'Yes';
}



