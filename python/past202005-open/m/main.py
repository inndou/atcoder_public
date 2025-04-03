import queue
import sys

n, m = map(int, input().split())

maps = [[] for i in range(n)]
print(maps)
for i in range(m):
    v1, v2 = map(int, input().split())
    maps[v1 - 1].append(v2 - 1)
    maps[v2 - 1].append(v1 - 1)

s = int(input())- 1
k = int(input())

ts = list(map(lambda x: x - 1, map(int, input().split())))

if not s in ts:
    ts.append(s)



print(maps)
print(ts)

# t相互間の幅優先探索
t_dists = {}
for t in ts:
    start = t
    dists = [-1] * n
    dists[start] = 0
    print(dists)
    que = queue.Queue()
    que.put(start)

    while not que.empty():
        node = que.get()
        dist = dists[node]

        for neighbor_node in list(maps)[node]:
            # 探索済み
            if(dists[neighbor_node] != -1):
                continue

            que.put(neighbor_node)
            dists[neighbor_node] = dist + 1

    print(dists)

    t_dists[t] = {}
    for t_tmp in ts:
        t_dists[t][t_tmp] = dists[t_tmp]

print(t_dists)

min_t_dists = t_dists
# ワーシャルフロイド
for i in ts:
    for x in ts:
        for y in ts:
            min_t_dists[x][y] = min(min_t_dists[x][y], min_t_dists[x][i] + min_t_dists[y][i])

print(min_t_dists)



# 巡回セールスマン
costs = {}
for i_bit in range(1 << len(ts)):
    costs[i_bit] = {}
    for j in range(len(ts)):
        costs[i_bit][j] = sys.maxsize


print(costs)
for i_bit in range(1 << len(ts)):
    for j in range(len(ts)):
        for k in range(len(ts)):
            # 探索済み
            if (i_bit >> k) & 1 == 1 or j == k:
            # if (i_bit >> j) & 1 == 1 or (i_bit >> k) & 1 == 1 or j == k:
                continue

            # 訪問あり
            costs[i_bit | 1 << k][k] = min(
                costs[i_bit | 1 << k][k],
                costs[i_bit][j] + min_t_dists[j][k]
            )

print(costs)





























