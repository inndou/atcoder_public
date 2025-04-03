<?php

[$h] = fscanf(STDIN, "%d");
//[$n, $l] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));

echo $h;
$l = 2 ** $h;
$r = 2 ** ($h + 1) - 1;
echo "{$l} {$r}";