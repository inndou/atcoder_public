<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $l] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
$lrs = [];
for($i = 0; $i < $n; $i++) {
    $stdin = trim(fgets(STDIN));
	[$l, $r] = array_map('intval', explode(' ', $stdin));
//    if($l !== -1) {
//        $l--;
//    }
//    if($r !== -1) {
//        $r--;
//    }
    $lrs[] = [$l, $r];
}

dfs(0);

# -1 の場合、子がない
function dfs(int $node): void
{
    global $lrs;

    // 再帰完了条件
    if($node === -1) {
        return;
    }

    dfs($lrs[$node][0]);
    echo $node . PHP_EOL;
    dfs($lrs[$node][1]);
}

