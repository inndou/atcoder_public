
#n = int(input())
a, b = map(int, input().split())
#a_s = input().split()
#a_s = []
#for i in range(n):
#    a_s.append(input().split())

def calc1(a, b, x):
    return b * x + a * (1 + x) ** (-1 / 2)

def calc2(a, b, x):
    return b - a * (1 + x) ** (-3 / 2) / 2

ok = -1
ng = 10 ** 18
while ng - ok > 1:
    mid = (ok + ng) // 2
    if calc2(a, b, mid) < 0:
        ok = mid
    else:
        ng = mid

if ok == -1:
    ans = a
else:
    ans = min(calc1(a, b, ok), calc1(a, b, ok + 1))

print(ans)



