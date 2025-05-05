#!/usr/bin/env bash

read -r s;
read -r t;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

if [ $s == $t ]; then
  echo 'Yes';
  exit;
fi;

#echo $s
for((i = 1; i < ${#s}; i++)); do
#  echo "${s:0:i - 1}""${s:i:1}""${s:i - 1:1}""${s:i + 1}"
  if [ "${s:0:i - 1}""${s:i:1}""${s:i - 1:1}""${s:i + 1}" == "$t" ] ; then
    echo 'Yes';
    exit;
  fi;
done;
echo 'No';
#echo $t

