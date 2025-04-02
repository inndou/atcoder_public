#!/usr/bin/env bash

#read -r n;
read -r a b;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

echo "scale=5;(${a} - ${b}) / 3 + ${b}" | bc;
