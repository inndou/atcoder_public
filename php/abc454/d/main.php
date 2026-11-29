<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $t; $i++) {
    [$a] = fscanf(STDIN, "%s");
    [$b] = fscanf(STDIN, "%s");
    $a_changes = change($a);
    $b_changes = change($b);
    if($a_changes === $b_changes) {
        echo 'Yes' . PHP_EOL;
    } else {
        echo 'No' . PHP_EOL;
    }
}

function change(string $str): array {
    $str_len = strlen($str);
    $stacks = [];
    for($i = 0; $i < $str_len; $i++) {
        $char = $str[$i];
        $stacks[] = $char;
        while(count($stacks) >= 4) {
            $stack_len = count($stacks);
            if(
                $stacks[$stack_len - 4] === '('
                && $stacks[$stack_len - 3] === 'x'
                && $stacks[$stack_len - 2] === 'x'
                && $stacks[$stack_len - 1] === ')'
            ) {
                array_pop($stacks);
                array_pop($stacks);
                array_pop($stacks);
                array_pop($stacks);
                $stacks[] = 'x';
                $stacks[] = 'x';
            } else {
                break;
            }
        }
    }
    return $stacks;
}
