<?php

[$m] = fscanf(STDIN, "%d");
[$s1] = fscanf(STDIN, "%s");
[$s2] = fscanf(STDIN, "%s");
[$s3] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$s1 = str_repeat($s1, 3);
$s2 = str_repeat($s2, 3);
$s3 = str_repeat($s3, 3);

$ans = PHP_INT_MAX;
$ans = min($ans, calcPosCnt($s1, $s2, $s3));
$ans = min($ans, calcPosCnt($s1, $s3, $s2));
$ans = min($ans, calcPosCnt($s2, $s1, $s3));
$ans = min($ans, calcPosCnt($s2, $s3, $s1));
$ans = min($ans, calcPosCnt($s3, $s1, $s2));
$ans = min($ans, calcPosCnt($s3, $s2, $s1));
if ($ans === PHP_INT_MAX) {
    $ans = -1;
}
echo $ans . PHP_EOL;

function calc($s1, $s2, $s3) {
    $s = [$s1, $s2, $s3];
    global $robot_num;
    $ans = PHP_INT_MAX;
    for($i = 0; $i <= 9; $i++) { // char
        $poss = [];
        for($j = 0; $j < 3; $j++) { // reel
            for ($pos = 0; $pos < $robot_num * 3; $pos++) { // pos
                if ($s[$j][$pos] == $i) {
                    if (in_array($pos, $poss) === false) {
                        $poss[] = $pos;
                        break;
                    }
                }
            }
        }
        if(count($poss) >= 3) {
            $ans = min($ans, max($poss));
        }
    }
    return $ans;
}

