import sys

n = int(input())
s = input()

cums = {0: [0, 0]}
for i in range(1, n + 1):
    cums[i] = [0, 0]
    if s[i - 1] == 'E':
        cums[i][0] = cums[i - 1][0] + 1
        cums[i][1] = cums[i - 1][1]
    else:
        cums[i][0] = cums[i - 1][0]
        cums[i][1] = cums[i - 1][1] + 1

ans = sys.maxsize
for i in range(n):
    value = cums[i][1] + cums[n][0] - cums[i][0] # 左のW + 右のE
    if s[i] == 'E': # 自身についての調整
        value -= 1
    else:
        pass

    ans = min(ans, value)

print(ans)