#!/usr/bin/env bash

read -r n;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

k=0;
while ((2 ** k <= n)); do
  ((k++));
done;
((k--));

echo "$k";