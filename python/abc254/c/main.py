import sys

n, k = map(int, input().split())
a_s = list(map(int, input().split()))

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

if n > k * 2:
    outside_max = -sys.maxsize
    outside_min = sys.maxsize
    inside_max = -sys.maxsize
    inside_min = sys.maxsize

    # TODO 並び替えた時の真ん中の値にinsideが全部入るか
    for i in range(n):
        if i < k:
            # outside
            outside_max = max(outside_max, a_s[i])
            outside_min = max(outside_min, a_s[i])
        elif n - i < k:
            # outside
            outside_max = max(outside_max, a_s[i])
            outside_min = max(outside_min, a_s[i])
        else:
            # inside
            inside_max = max(inside_max, a_s[i])
            inside_min = max(inside_min, a_s[i])

