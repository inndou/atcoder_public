<?php

[$lx] = fscanf(STDIN, "%d");
[$ly, $lz] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");

echo ($lx + $ly + $lz) . ' ' . $s . PHP_EOL;