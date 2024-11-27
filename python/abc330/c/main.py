import sys
from math import sqrt
from math import floor

d = int(input())

ans = sys.maxsize
for x in range(pow(10, 6)):
    if d - pow(x, 2) < 0:
        continue

    y = floor(sqrt(d - pow(x, 2)))

    ans = min(d - pow(x, 2) - pow(y, 2), ans)

print(ans)
