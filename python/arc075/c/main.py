
n = int(input())


score_totals = [ [False] * 10001 for _ in range(0, n + 1)]
score_totals[0][0] = True

import pydevd_pycharm
pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

for i in range(1, n + 1):
    score_cur = int(input())

    for j in range(0, 10001):
        # 正解
        if score_totals[i - 1][j] == True:
            if (j + score_cur) % 10 != 0:
                score_totals[i][j + score_cur] = True

            score_totals[i][j] = True

ans = -1
for key, value in enumerate(score_totals[n]):
    if value == True:
        ans = max(ans, key)

print(ans)