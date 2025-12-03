<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = [];
for


// TODO dfs
// TODO 20251025 1つの場合、全部・2つの場合、全部の組み合わせ・3つの場合、dp
//   dps[i][j][k] = 最後にiを選んだ・2個前にkを選んだ・j個選んだ = 個数
//    x - as[i]  = as[i] - as[k]
//   dps[i][j][k] = 初項・2項目・j個選んだ = 個数 でもok
