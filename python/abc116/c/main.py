
n = int(input())
a_s = list(map(int, input().split()))


ans = 0
i_pre = 0
for i in a_s:
    if i - i_pre > 0:
        ans += i - i_pre

    i_pre = i

print(ans)
