
n = int(input())
s = input()
t = input()

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

for i in range(n):
    if s[i:] == t[:n - i]:
        print(n + i)
        exit()

print(2 * n)
