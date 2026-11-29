<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$stacks = [];
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    if(count($stacks) < 3) {
        $stacks[] = $a;
    } else {
        $is_pop = false;
        while(count($stacks) >= 3) {
            if($stacks[count($stacks) - 1] === $a && $stacks[count($stacks) - 2] === $a && $stacks[count($stacks) - 3] === $a) {
                array_pop($stacks);
                array_pop($stacks);
                array_pop($stacks);
                $is_pop = true;
            } else {
                break;
            }
        }
        if($is_pop === false) {
            $stacks[] = $a;
        }
    }
}
echo count($stacks) . PHP_EOL;

