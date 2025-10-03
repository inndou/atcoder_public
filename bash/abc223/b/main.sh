#!/usr/bin/env bash

read -r s;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

declare -a ss

for ((i = 0; i < "${#s}"; i++)); do
#  echo $s
  s="${s:1}${s:0:1}"
  ss[i]=$s
done;
echo "${ss[*]}"
ss=($(printf "%s\n" "${ss[@]}" | sort -n))
echo "${ss[0]}"
echo "${ss[n-1]}"

