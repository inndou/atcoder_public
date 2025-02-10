
from collections import deque


#n = int(input())
h, w, d = map(int, input().split())
#a_s = input().split()
maps: list[list[str]] = []
for i in range(h):
   maps.append(list(input()))



# 初期値の特定
starts: list[tuple[int, int]] = []
for i in range(h):
    for j in range(w):
        if maps[i][j] == 'H':
            starts.append((i, j))

dists = [[-1] * w for _ in range(h)]
que = deque()
for height, width in starts:
    dists[height][width] = 0
    que.append((height, width))

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

ys = [1, 0, -1, 0]
xs = [0, -1, 0, 1]
while len(que) > 0:
    [height, width] = que.popleft()
    dist = dists[height][width]

    for i in range(4):
        neighbor_height = height + ys[i]
        neighbor_width = width + xs[i]

        # 範囲外
        if neighbor_height < 0 or h <= neighbor_height or neighbor_width < 0 or w <= neighbor_width:
            continue

        # 探索済み
        if dists[neighbor_height][neighbor_width] >= 0:
            continue

        # 壁
        if maps[neighbor_height][neighbor_width] == "#":
            continue

        # 加湿の限界(現在地)
        if dists[height][width] == d:
            continue

        dists[neighbor_height][neighbor_width] = dist + 1
        que.append([neighbor_height, neighbor_width])

ans = 0
for i in range(h):
    for j in range(w):
        if dists[i][j] >= 0:
            ans += 1

print(ans)




