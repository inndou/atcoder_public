import sys

N, W = list(map(int, input().split()))

maps = []
for _ in range(N):
    wvs =  list(map(int, input().split()))
    maps.append(wvs)



dps = [[-sys.maxsize - 1] * (W + 1) for _ in range(N + 1)]
dps[0][0] = 0

for i in range(1, N + 1):
    w_cur, v_cur = maps[i - 1]

    for w_pre in range(W + 1):
        # 追加あり
        if w_pre + w_cur <= W:
            dps[i][w_pre + w_cur] = max(
                dps[i][w_pre + w_cur],
                dps[i - 1][w_pre] + v_cur
            )


        # 追加なし
        dps[i][w_pre] = max(dps[i][w_pre], dps[i - 1][w_pre])



print(max(dps[N]))

