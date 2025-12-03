<?php
//[$n] = fscanf(STDIN, "%d");
[$n, $l, $r] = fscanf(STDIN, "%d %d %d");
$l--; $r--;
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = $l; $i <= $r; $i++) {
    if($s[$i] !== 'o') {
        echo 'No' . PHP_EOL;
        exit;
    }
}
echo 'Yes' . PHP_EOL;
