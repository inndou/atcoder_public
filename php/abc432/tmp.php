<?php
/**
 * Date: 2026/01/28
 */


//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < strlen($s) - $k; $i++) {
    $is_ok = true;
    for($j = 0; $j < $k; $j++) {
        if($s[$i + $j] === 'X') {
            $is_ok = false;
            break;
        }
    }

    if($is_ok) {
        $ans++;
        for($j = 0; $j < $k; $j++) {
            $s[$i + $j] = 'X';
        }
    }
}

echo $ans . PHP_EOL;


//if($sab === '>') {
//    if($sac === '>') {
//        if($sbc === '>') {
//            echo 'B' . PHP_EOL;
//        } else {
//            echo 'C' . PHP_EOL;
//        }
//    } else {
//        echo 'A' . PHP_EOL;
//    }
//} else {
//    if($sac === '>') {
//        echo 'A' . PHP_EOL;
//    } else {
//        if($sbc === '>') {
//            echo 'C' . PHP_EOL;
//        } else {
//            echo 'B' . PHP_EOL;
//        }
//    }
//}





//if(abs($a - $b) === 1 || abs($a - $b) === 9) {
//    echo 'Yes' . PHP_EOL;
//} else {
//    echo 'No' . PHP_EOL;
//}


