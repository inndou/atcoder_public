import sys

#n = int(input())
n, m = map(int, input().split())
x_s = list(map(int, input().split()))

# cy_s: list[list[int]] = [[]] * m
# for i in range(m):
#    c, y = map(int, input().split())
#    cy_s[i] = [c, y]
cy_s = {}
for i in range(m):
    c, y = map(int, input().split())
    cy_s[c] = y

# print(cy_s)

dps: list[list[int]] = [[-sys.maxsize] * (n + 1) for _ in range(n + 1)]
dps[0][0] = 0
# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)
for i in range(1, n + 1): # トス
    for j in range(n): # カウンター(与える
        if dps[i - 1][j] >= 0:
            # 表(カウンター + 1, $x)
            if (j + 1) in cy_s: # ボーナスあり
                dps[i][j + 1] = max(dps[i - 1][j] + x_s[i - 1] + cy_s[j + 1], dps[i][j + 1])
            else:
                dps[i][j + 1] = max(dps[i - 1][j] + x_s[i - 1], dps[i][j + 1])
            # 裏(カウンター + 0, 0)
            dps[i][0] = max(dps[i - 1][j], dps[i][0])

print(max(*dps[n]))