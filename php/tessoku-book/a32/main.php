<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $a, $b] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, $n + 1, false);
for($i = 0; $i < min($a, $b); $i++) {
    $dps[$i] = false;
}

for($i = min($a, $b); $i <= $n; $i++) {
    if($i >= $a && $dps[$i - $a] === false) {
        $dps[$i] = true;
    } else if($i >= $b && $dps[$i - $b] === false) {
        $dps[$i] = true;
    } else {
        $dps[$i] = false;
    }
}
if($dps[$n] === true) {
    echo 'First' . PHP_EOL;
} else {
    echo 'Second' . PHP_EOL;
}


//$dps = array_fill(0, $n + 1, false);
//for ($i = 1; $i <= $n; $i++) {
//    // どちらか一方がfalse(相手が必敗)の場合、true(自分が必勝)にできる
//    if(($i - $a >= 0 && $dps[$i - $a] === false)
//        || ($i - $b >= 0 && $dps[$i - $b] === false)
//    ) {
//        $dps[$i] = true;
//    }
//}
//
//
//for ($i = 1; $i <= $n; $i++) {
//    // 今false(相手が必敗)の場合、次にtrue(自分が必勝)にできる
//    if($dps[$i] === false) {
//        if ($i + $a <= $n) {
//            $dps[$i + $a] = true;
//        }
//        if ($i + $b <= $n) {
//            $dps[$i + $b] = true;
//        }
//    }
//}
//
//if($dps[$n] === true) {
//    echo 'First' . PHP_EOL;
//} else {
//    echo 'Second' . PHP_EOL;
//}
