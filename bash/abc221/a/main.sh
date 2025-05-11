#!/usr/bin/env bash

read -r a b;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

echo $((32 ** (a - b)));

