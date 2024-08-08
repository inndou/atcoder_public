
# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

n = int(input())
aas = list(map(int, input().split()))

multiply = 1
total = 1
for i in range(n):
    if aas[i] % 2 == 1:
        multiply *= 1
    else:
        multiply *= 2

    total *= 3

print(total - multiply)

