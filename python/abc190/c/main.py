
n, m = map(int, input().split())


abs = []
for _ in range(0, m):
    abs.append(list(map(int, input().split())))

k = int(input())

cds = []
for i in range(1, k + 1):
    cds.append(list(map(int, input().split())))

ball_totals = []

def calc(balls, depth):
    # 再起完了条件
    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    if depth >= k:
        ball_totals.append(balls)
        return

    c, d = cds[depth]
    ball_cs = balls.copy()
    ball_cs.add(c)
    calc(ball_cs, depth + 1)

    ball_ds = balls.copy()
    ball_ds.add(d)
    calc(ball_ds, depth + 1)

calc(set(), 0)

ans = 0
for i in ball_totals:
    con_count = 0
    for a, b in abs:
        if a in i and b in i:
            con_count += 1

    ans = max(ans, con_count)

print(ans)






