<?php

[$a] = fscanf(STDIN, "%d");
[$b, $c] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");

echo ($a + $b + $c) . ' ' . $s . PHP_EOL;