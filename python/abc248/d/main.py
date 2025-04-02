
n = int(input())
#n, m = map(int, input().split())
a_s = list(map(int, input().split()))
q = int(input())
#a_s = []
dists = [{} for i in range(0, n + 1)]
print(dists)
for i in range(1, n + 1):
    dists[a_s[i - 1]][i] = 1

for i in range(q):
   l, r, x = map(int, input().split())
   # にぶたん？

print(dists)


