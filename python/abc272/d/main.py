import heapq
import math


#n = int(input())
n, m = map(int, input().split())
#a_s = input().split()
#a_s = []
#for i in range(n):
#    a_s.append(input().split())


maps: list[list[int]] = [[-1] * n for _ in range(n)]

directions = set()
for i in range(0, math.isqrt(m) + 1):
    for j in range(0, math.isqrt(m) + 1):
        if i ** 2 + j ** 2 == m:
            directions.add(f'{i}:{j}')
            directions.add(f'{-i}:{j}')
            directions.add(f'{i}:{-j}')
            directions.add(f'{-i}:{-j}')

# print(list(directions))

que = []
heapq.heapify(que)
heapq.heappush(que, [0, '0:0'])

dists = [[-1] * n for _ in range(n)]
dists[0][0] = 0

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

while len(que):
    priority, node = heapq.heappop(que)
    y, x = map(int, node.split(':'))

    for direction in directions:
        direction_y, direction_x = map(int, direction.split(':'))
        neighbor_y = y + direction_y
        neighbor_x = x + direction_x

        # 範囲外
        if neighbor_x < 0 or n <= neighbor_x or neighbor_y < 0 or n <= neighbor_y:
            continue

        # 探索済み
        if dists[neighbor_y][neighbor_x] != -1:
            continue

        dists[neighbor_y][neighbor_x] = dists[y][x] + 1
        heapq.heappush(que, [dists[neighbor_y][neighbor_x], f'{neighbor_y}:{neighbor_x}'])

for dist_values in dists:
    print(*dist_values)



















