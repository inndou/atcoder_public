import heapq
import sys

n = int(input())
#n, m = map(int, input().split())
#a_s = input().split()
#a_s = []


graphs = [{} for _ in range(n - 1)]
for i in range(n - 1):
    a, b, x = map(int, input().split())
    if i + 1 in graphs[i]:
        graphs[i][i + 1] = min(graphs[i][i + 1], a)
    else:
        graphs[i][i + 1] = a

    if x - 1 in graphs[i]:
        graphs[i][x - 1] = min(graphs[i][x - 1], b)
    else:
        graphs[i][x - 1] = b

# ダイクストラ
que = []
heapq.heapify(que)
heapq.heappush(que, (0, 0))
dists = [sys.maxsize] * n
dists[0] = 0
visiteds = [False] * n

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)


while len(que) > 0:
    priority, node = heapq.heappop(que)
    dist = dists[node]

    if visiteds[node]:
        continue

    visiteds[node] = True


    if node == n - 1:
        continue

    for neighbor_node, neighbor_node_dist in graphs[node].items():
        # 距離が足りない
        if dists[node] + neighbor_node_dist >= dists[neighbor_node]:
            continue

        dists[neighbor_node] = dists[node] + neighbor_node_dist
        heapq.heappush(que, (dists[neighbor_node], neighbor_node))

print(dists[n - 1])
