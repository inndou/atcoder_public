import sys

s = input()
k = int(input())
#n, m = map(int, input().split())
#a_s = input().split()
#a_s = []
#for i in range(n):
#    a_s.append(input().split())

n: int = len(s)
j: int = 0
dot_count: int = 0
if s[0] == '.':
    dot_count = 1
ans: int = -sys.maxsize

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

for i in range(n):

    if s[i] == ".":
        dot_count -= 1

    while j < n and (s[j] != "." or dot_count < k): # 次のjについて判定
        # 今のj
        if s[j] == ".":
            dot_count += 1

        ans = max(ans, j - i)

        j += 1

    # if j < i

print(ans)