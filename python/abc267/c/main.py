
n, m = map(int, input().strip().split())
a_s = map(int, input().strip().split())

for i in range(n):
    n -= a_s[i]
    if n < 0:
        print(-1)
        exit()



