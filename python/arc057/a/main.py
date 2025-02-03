
a, k = map(int, input().split())

day = 0

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)


if k == 0:
    print((2 * 10 ** 12) - a)
    exit()


while 2 * 10 ** 12 > a:
    a += 1 + k * a
    day += 1

print(day)
