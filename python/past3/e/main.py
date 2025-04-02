
n, m, q = list(map(int, input().split()))
maps = []
for i in range(n):
    rows = []
    maps.append(rows)

for i in range(m):
    u, v = list(map(int, input().split()))
    maps[u - 1].append(v - 1)
    maps[v - 1].append(u - 1)


ccs = list(map(int, input().split()))

# クエリ
for i in range(q):
    queries = list(map(int, input().split()))
    if queries[0] == 1:
        print(ccs[queries[1] - 1])
        for j in maps[queries[1] - 1]:
            ccs[j] = ccs[queries[1] - 1]
    else:
        print(ccs[queries[1] - 1])
        ccs[queries[1] - 1] = queries[2]
