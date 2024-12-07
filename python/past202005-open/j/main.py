import sys

n, m = map(int, input().split())

a_s = list(map(int, input().split()))
dists = [0] * (n + 1)
dists[-1] = sys.maxsize
dists[n] = -sys.maxsize

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

for a in a_s:

    # 二分探索
    ng = -1
    ok = n
    while ok - ng > 1:
        mid = (ok + ng) // 2
        if dists[mid] < a:
            ok = mid
        else:
            ng = mid

    # print(dists)
    if ok == n:
        print(-1)
        continue
    else:
        print(ok + 1)

    dists[ok] = a





