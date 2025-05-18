#!/usr/bin/env bash

read -r n;
#read -r n m;
#read -r -a as
#as=();
#while read -r line; do
#	as+=("$line");
#done;

declare -a counts
a=4
for((i = 0; i < n - 1; i++)); do
  read -r -a lines;
  if [[ -v counts[${lines[0]}] ]]; then
    counts[lines[0]]=$(("${counts[lines[0]]}" + 1))
  else
    counts[lines[0]]=1
  fi
  if [[ -v counts[${lines[1]}] ]]; then
    counts[lines[1]]=$(("${counts[lines[1]]}" + 1))
  else
    counts[lines[1]]=1
  fi
done

for count in "${counts[@]}"; do
  if (( count == n - 1)); then
    echo 'Yes'
    exit;
  fi
done
echo 'No'

#for key in "${!counts[@]}"; do
#  echo $key "${counts[$key]}"
#done

#declare -A graphs
#for((i = 0; i < n - 1; i++)); do
#  read -r -a lines;
#  graphs["${lines[0]}","${lines[1]}"]=1
#  graphs["${lines[1]}","${lines[0]}"]=1
##  for line in "${lines[@]}"; do
##    echo $i $line
##    :
##  done
#done
#
##echo "${!graphs[*]}"
#for((i = 1; i <= n; i++)); do
#  ans=0
#  for key in "${!graphs[@]}"; do
#    IFS=, read -r -a arr <<< $key
##    echo "${arr[0]}"
#    if (( "${arr[0]}" == i )); then
#      ans=$((ans + 1))
#    fi
#  done
#
#  if ((ans == n - 1)); then
#    echo 'Yes'
#    exit
#  fi
#done
#
#
#echo 'No'

