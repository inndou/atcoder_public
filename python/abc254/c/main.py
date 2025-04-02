import sys

#n = int(input())
n, k = map(int, input().split())
a_s = list(map(int, input().split()))
#a_s = []
#for i in range(n):
#    a_s.insert(list(input().split())

a_sorteds = [[] for _ in range(k)]
for i in range(n):
    a_sorteds[i % k].append(a_s[i])

for i in range(k):
    a_sorteds[i].sort()

for i in range(n):
    a_s[i] = a_sorteds[i % k][i // k]

isSorted = True
a_prev = -sys.maxsize
for i in range(n):
    a = a_s[i]
    if(a < a_prev):
        isSorted = False
        break
    a_prev = a

if isSorted:
    print("Yes")
else:
    print("No")
