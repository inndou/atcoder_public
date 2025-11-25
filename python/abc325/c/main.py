import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")

sys.setrecursionlimit(10**7)

h, w = map(int, input().split())
y_s = [1, 0, -1, 0, 1, -1, -1, 1]
x_s = [0, 1, 0, -1, 1, 1, -1, -1]


def main():
    grids = []
    for i in range(h):
        s_s = list(input())
        grids.append(s_s)

    ans = 0
    visiteds = [[False] * w for _ in range(h)]
    for y in range(h):
        for x in range(w):
            if grids[y][x] == '.':
                continue

            if visiteds[y][x]:
                continue
            visiteds[y][x] = True
            dfs(grids, y, x, visiteds)
            ans += 1

    print(ans)


def dfs(grids: list[list[str]], y: int, x: int, visiteds: list[list[bool]]) -> None:
    for i in range(8):
        neighbor_y = y + y_s[i]
        neighbor_x = x + x_s[i]

        # 範囲外
        if neighbor_y < 0 or neighbor_y >= h or neighbor_x < 0 or neighbor_x >= w:
            continue

        # センサー
        if grids[neighbor_y][neighbor_x] == '.':
            continue

        # 探索済み
        if visiteds[neighbor_y][neighbor_x]:
            continue

        visiteds[neighbor_y][neighbor_x] = True
        dfs(grids, neighbor_y, neighbor_x, visiteds)

if __name__ == "__main__":
    main()






# visiteds = [[-1] * w for _ in range(h)]
# direction_ys = [1, 0, -1, 0, 1, -1, -1, 1]
# direction_xs = [0, 1, 0, -1, 1, 1, -1, -1]
# group = 1
# for y in range(h):
#     for x in range(w):
#         visit_queue = queue.Queue()
#         visit_queue.put([y, x])
#
#         # 探索済み
#         if visiteds[y][x] >= 0:
#             continue
#
#         while not visit_queue.empty():
#             [y_pre, x_pre] = visit_queue.get()
#
#             for i in range(8):
#                 y_cur = y_pre + direction_ys[i]
#                 x_cur = x_pre + direction_xs[i]
#
#                 # 範囲外
#                 if y_cur < 0 or h <= y_cur or x_cur < 0 or w <= x_cur:
#                     continue
#
#                 # 探索済み
#                 if visiteds[y_cur][x_cur] >= 0:
#                     continue
#
#                 # センサー
#                 if maps[y_cur][x_cur] != '#':
#                     continue
#
#                 visiteds[y_cur][x_cur] = group
#                 visit_queue.put([y_cur, x_cur])
#
#         group += 1
#
# anss = {}
# for y in range(h):
#     for x in range(w):
#         if visiteds[y][x] > 0:
#             anss[visiteds[y][x]] = True
#
# print(len(anss))
