
n, p = list(map(int, input().split()))
aas = list(map(int, input().split()))

ans = 0
for a in aas:
    if(a < p):
        ans += 1

print(ans)
