#!/usr/bin/env bash

read -r -a ps;
#read -r s;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

s='abcdefghijklmnopqrstuvwxyz'
ans=()
for i in "${ps[@]}"; do
  ans+=("${s:$i - 1:1}")
#  echo "${s:$i - 1:1}"
done

IFS=''; echo "${ans[*]}"



