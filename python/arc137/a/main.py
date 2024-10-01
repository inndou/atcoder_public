import math

l, r = map(int, input().split())

ans = -1
buff = 100
# ri移動
for ri in range(r - buff, r + 1):
    # l移動
    for li in range(l, l + buff):
        if ri - li < 0:
            continue

        if math.gcd(li, ri) == 1:
             ans = max(ans, ri - li)

print(ans)


