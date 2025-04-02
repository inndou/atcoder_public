import queue

h, w = map(int, input().split())
maps = []
for i in range(h):
    s_s = list(input())
    maps.append(s_s)

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

visiteds = [[-1] * w for _ in range(h)]
direction_ys = [1, 0, -1, 0, 1, -1, -1, 1]
direction_xs = [0, 1, 0, -1, 1, 1, -1, -1]
group = 1
for y in range(h):
    for x in range(w):
        visit_queue = queue.Queue()
        visit_queue.put([y, x])

        # 探索済み
        if visiteds[y][x] >= 0:
            continue

        while not visit_queue.empty():
            [y_pre, x_pre] = visit_queue.get()

            for i in range(8):
                y_cur = y_pre + direction_ys[i]
                x_cur = x_pre + direction_xs[i]

                # 範囲外
                if y_cur < 0 or h <= y_cur or x_cur < 0 or w <= x_cur:
                    continue

                # 探索済み
                if visiteds[y_cur][x_cur] >= 0:
                    continue

                # センサー
                if maps[y_cur][x_cur] != '#':
                    continue

                visiteds[y_cur][x_cur] = group
                visit_queue.put([y_cur, x_cur])

        group += 1

anss = {}
for y in range(h):
    for x in range(w):
        if visiteds[y][x] > 0:
            anss[visiteds[y][x]] = True

print(len(anss))
