
import sys

n = int(input())
max_size = 10000

s_s = []
for i in range(n):
    s_s.append(int(input()))

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

dp = [[False] * (max_size + 1) for _ in range(n + 1)]
dp[0][0] = True

for i in range(1, n + 1):
    for j in range(max_size + 1):
        if dp[i - 1][j] and j + s_s[i - 1] <= max_size:
            # 追加なし
            dp[i][j] = True

            # 追加あり
            dp[i][j + s_s[i - 1]] = True


max_value = -sys.maxsize
for i in range(max_size + 1):
    if dp[n][i] and i > max_value and i % 10 != 0:
        max_value = i

if max_value == -sys.maxsize:
    print(0)
else:
    print(max_value)
