#!/usr/bin/env bash

IFS=. read -r -a as;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

if (( as[1] <= 2 )); then
  echo "${as[0]}-";
elif (( as[1] <= 6 )); then
  echo "${as[0]}";
else
  echo "${as[0]}+";
fi

