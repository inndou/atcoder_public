import sys
from math import isqrt

d = int(input())

ans = sys.maxsize
for x in range(isqrt(d) + 1):
    if d - pow(x, 2) < 0:
        continue

    y = isqrt(d - pow(x, 2))
    ans = min(abs(d - pow(x, 2) - pow(y, 2)), ans)

    y = isqrt(d - pow(x, 2)) + 1
    ans = min(abs(d - pow(x, 2) - pow(y, 2)), ans)
print(ans)
