
n, m = map(int, input().split())
a_set = set(list(map(int, input().split())))

# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

if 1 in a_set:
    print(-1)
    exit()

ans_s = []
buff = -1
for i in range(1, n + 1):
    if i in a_set:
        if i + 1 <= n:
            ans_s.append(i + 1)
            if buff == -1:
                buff = i # スキップしたiを入れる
        else:
             print(-1)
             exit()
    else:
        if buff == -1:
            ans_s.append(i)
        else: # buffがあったら入れる
            ans_s.append(buff)
            buff = -1

print(*ans_s)

