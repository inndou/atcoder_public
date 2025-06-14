<?php


[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$x, $y] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $n - 1; $i++) {
    if (
        (substr($s, $i, 1) === 'a' && substr($s, $i + 1, 1) === 'b')
        || (substr($s, $i, 1) === 'b' && substr($s, $i + 1, 1) === 'a')
    ) {
        echo 'Yes' . PHP_EOL;
        exit;
    }
}

echo 'No' . PHP_EOL;











//[$n] = fscanf(STDIN, "%d");
//[$s] = fscanf(STDIN, "%s");
//
//if(strstr($s, 'ab') || strstr($s, 'ba')) {
//	echo 'Yes' . PHP_EOL;
//} else {
//	echo 'No' . PHP_EOL;
//}
//

