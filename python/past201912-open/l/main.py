import heapq

n, m = map(int, input().split())

large_towers = [[] for _ in range(n)]
for i in range(n):
    x, y, c = map(int, input().split())
    large_towers[i] = [x - 1, y - 1, c - 1]

small_towers = [[] for _ in range(m)]
for i in range(m):
    x, y, c = map(int, input().split())
    small_towers[i] = [x - 1, y - 1, c - 1]

# ユークリッド
maps = [[] for _ in range(n)]
for i in range(n):
    for j in range(i + 1, n):

        [x1, y1, c1] = large_towers[i]
        [x2, y2, c2] = large_towers[j]

        # 単純な距離
        dist = pow(pow(x1 - x2, 2) + pow(y1 - y2, 2), 1 / 2)
        if c1 != c2: dist *= 10

        # small_tower
        for k in range(m):
            [x3, y3, c3] = small_towers[k]
            dist1 = pow(pow(x1 - x3, 2) + pow(y1 - y3, 2), 1 / 2)
            if c1 != c3: dist1 *= 10
            dist2 = pow(pow(x2 - x3, 2) + pow(y2 - y3, 2), 1 / 2)
            if c2 != c3: dist2 *= 10
            dist_with_small_tower = dist1 + dist2
            dist = min(dist, dist_with_small_tower)

        maps[i].append([j, dist])
        maps[j].append([i, dist])

print(maps)
# 最小全域木

que = []
heapq.heapify(que)
heapq.heappush(que, (0, 0))
marked = [False] * n
marked[0] = True
marked_number = 1

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

ans = 0
while marked_number < n:
    node, priority = heapq.heappop(que)

    for neighbor_node, dist in maps[node]:
        if marked[neighbor_node] == True:
            continue

        marked[neighbor_node] = True
        marked_number = len(marked)
        heapq.heappush(que, (neighbor_node, dist))
        ans += dist

print(ans)


























