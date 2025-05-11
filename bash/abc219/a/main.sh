#!/usr/bin/env bash

read -r x;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

if ((x < 40)); then
  echo $((40 - x))
elif ((x < 70)); then
  echo $((70 - x))
elif ((x < 90)); then
  echo $((90 - x))
else
  echo expert
fi

