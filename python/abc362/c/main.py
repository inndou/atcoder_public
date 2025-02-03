
n = int(input())

l_sum = 0
r_sum = 0
for i in range(n):
    l, r = map(int, input().split())
    l_sum += l
    r_sum += r

if l_sum <= 0 and r_sum >= 0:
    print("Yes")
    exit()

print("No")
