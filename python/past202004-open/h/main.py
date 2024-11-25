from bisect import insort
import queue

n, m = map(int, input().split())


maps = []
for _ in range(n):
    s = input()
    maps.append(list(input()))

# TODO s, gの入れ替え


import pydevd_pycharm
pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

ys = [1, 0, -1, 0]
xs = [0, -1, 0, 1]

# TODO どうやって連番ふる？
graphs = []

def bfs(start, goal, start_pos):
    que = queue.Queue()
    que.put(start_pos)

    dists = [[-1] * m for _ in range(n)]
    dists[start_pos[0]][start_pos[1]] = 0

    while not que.empty():
        start_y, start_x = que.get()

        # goal発見
        if maps[start_y][start_x] == goal:
            print(start_y, start_x)

        for i in range(4):
            neighbor_y = ys[i] + start_y
            neighbor_x = xs[i] + start_x
            # 範囲外
            if neighbor_y < 0 or n <= neighbor_y or neighbor_x < 0 or m <= neighbor_x:
                continue

            # 探索済み
            if dists[neighbor_y][neighbor_x] != -1:
                continue

            que.put([neighbor_y, neighbor_x])
            dists[neighbor_y][neighbor_x] = dists[start_y][start_x] + 1

    print(dists)

bfs(0, 1, [0, 1])


