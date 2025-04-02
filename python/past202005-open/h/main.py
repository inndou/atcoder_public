import sys

n, l = map(int, list(input().split()))
xs = list(map(int, list(input().split())))
ts = list(map(int, list(input().split())))



hurdles = [False] * (l + 1)
for x in xs:
    hurdles[x] = True

maps = [sys.maxsize] * (l + 1)
maps[0] = 0


for i in range(0, l + 1):
    # 1
    if i >= 1:
        maps[i] = min(
            maps[i],
            maps[i - 1] + ts[0]
        )
    # 2
    if i >= 2:
        maps[i] = min(
            maps[i],
            maps[i - 2] + ts[0] + ts[1]
        )
    # 4
    if i >= 4:
        maps[i] = min(
            maps[i],
            maps[i - 4] + ts[0] + ts[1] * 3
        )

    # 地面にいるとき
    if hurdles[i] == True:
        maps[i] += ts[2]

# ゴール地面
# そのまま

# ゴール手前からジャンプ
# 1
# maps[l] = min(
#     maps[l],
#     maps[l - 1] + int(ts[0] / 2) + int(ts[1] / 2)
# )
# 4
maps[l] = min(
    maps[l],
    maps[l - 1] + int(ts[0] / 2) + int(ts[1] / 2),
    maps[l - 2] + int(ts[0] / 2) + int(ts[1] / 2 * 3),
    maps[l - 3] + int(ts[0] / 2) + int(ts[1] / 2 * 5)
)

print(maps[l])


























































































