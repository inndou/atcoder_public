<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $x, $y] = fscanf(STDIN, "%d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

// TODO secret memo
// 行動した後の$i インクリメント

$maps = [];
for($i = 0; $i < $h; $i++) {
    $stdin = trim(fgets(STDIN));
    $maps[$i] = str_split($stdin);
}
[$t] = fscanf(STDIN, "%s");

$visited = array_fill(0, $h, array_fill(0, $w, false));
for($i = 0; $i < strlen($t); $i++) {
    $char = $t[$i];
//    echo $char . PHP_EOL;
    if($char === 'U') {
        if(isset($maps[$x - 2][$y - 1]) && $maps[$x - 2][$y - 1] !== '#') {
            if($maps[$x - 2][$y - 1] === '@') {
                $visited[$x - 2][$y - 1] = true;
            }
            $x--;
        }
    } else if($char === 'D') {
        if(isset($maps[$x][$y - 1]) && $maps[$x][$y - 1] !== '#') {
            if($maps[$x][$y - 1] === '@') {
                $visited[$x][$y - 1] = true;
            }
            $x++;
        }
    } else if($char === 'L') {
        if(isset($maps[$x - 1][$y - 2]) && $maps[$x - 1][$y - 2] !== '#') {
            if($maps[$x - 1][$y - 2] === '@') {
                $visited[$x - 1][$y - 2] = true;
            }
            $y--;
        }
    } else if($char === 'R') {
        if(isset($maps[$x - 1][$y]) && $maps[$x - 1][$y] !== '#') {
            if($maps[$x - 1][$y] === '@') {
                $visited[$x - 1][$y] = true;
            }
            $y++;
        }
    }
}

$ans = 0;
for ($i = 0; $i < $h; $i++) {
    for ($j = 0; $j < $w; $j++) {
        if ($visited[$i][$j] === true) {
            $ans++;
        }
    }
}

echo "{$x} {$y} {$ans}" . PHP_EOL;




//
//
//$j = $x - 1; // 縦
//$k = $y - 1; // 横
//
//$ans = 0;
//$visited = array_fill(0, $h, array_fill(0, $w, false));
//for($i = 0; $i < strlen($t); $i++) {
//    $char = $t[$i];
//    if($char === 'U') {
//        if(isset($maps[$j - 1][$k]) && $maps[$j - 1][$k] !== '#') {
//            $j--;
//        }
//    } else if($char === 'D') {
//        if(isset($maps[$j + 1][$k]) && $maps[$j + 1][$k] !== '#') {
//            $j++;
//        }
//    } else if($char === 'L') {
//        if(isset($maps[$j][$k - 1]) && $maps[$j][$k - 1] !== '#') {
//            $k--;
//        }
//    } else if($char === 'R') {
//        if(isset($maps[$j][$k - 1]) && $maps[$j][$k + 1] !== '#') {
//            $k++;
//        }
//    }
//
//    if($visited[$j][$k] === false && $maps[$j][$k] === '@') {
//        $ans++;
//        $visited[$j][$k] = true;
//    }
//}
//
//$j++;
//$k++;
//echo "{$j} {$k} {$ans}" . PHP_EOL;
