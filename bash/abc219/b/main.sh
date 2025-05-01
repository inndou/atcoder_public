#!/usr/bin/env bash

read -r s1;
read -r s2;
read -r s3;
read -r t;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

declare -a ss
ss[0]="$s1"
ss[1]="$s2"
ss[2]="$s3"

for ((i=1; i<="${#t}"; i++)); do
  key="${t:i-1:1}"
  key=$((key - 1))
  echo -n "${ss[$key]}"
done
echo ''
