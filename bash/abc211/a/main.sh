#!/usr/bin/env bash

#read -r n;
read -r a b;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

SCALE=100000
a=$((a * SCALE))
b=$((b * SCALE))
x=$(((a - b) / 3 + b));
printf "%d.%05d\n" $((x / SCALE)) $((x % SCALE));
