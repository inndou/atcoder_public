import heapq
import sys

n, m, k = map(int, input().split())
graphs: list[dict[int, int]] = [{} for _ in range(n)]
for i in range(m):
    u, v, c = map(int, input().split())
    u -= 1; v -= 1
    if v in graphs[u]:
        c_pre = graphs[u][v]
        if c_pre > c:
            graphs[u][v] = c
            graphs[v][u] = c
    else:
        graphs[u][v] = c
        graphs[v][u] = c

que = []
heapq.heappush(que, (0, 0))
dists = [sys.maxsize] * n
dists[0] = 0
visiteds = [False] * n

while len(que) > 0:
    dist, node = heapq.heappop(que)

    if visiteds[node]:
        continue
    visiteds[node] = True

    for neighbor_node, neighbor_dist in graphs[node].items():
        # 距離
        if dists[neighbor_node] < dist + neighbor_dist:
            continue

        dists[neighbor_node] = dist + neighbor_dist
        heapq.heappush(que, (dist + neighbor_dist, neighbor_node))

if dists[n - 1] > k:
    print(-1)
    exit()
print(dists[n - 1])






