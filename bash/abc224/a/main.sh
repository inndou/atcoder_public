#!/usr/bin/env bash

read -r s;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

len=$(( "${#s}" - 2 ))
#echo $len
if [[ "${s:len}" == "er" ]]; then
  echo 'er'
  exit 0
fi
len=$(( "${#s}" - 3 ))
#echo $len
if [[ "${s:len}" == "ist" ]]; then
  echo 'ist'
  exit 0
fi
