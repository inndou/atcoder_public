from bisect import bisect_left

n = int(input())
s_s = list(map(int, input().strip().split()))
q = int(input())
t_s = list(map(int, input().strip().split()))

ans = 0
for t in t_s:
    key = bisect_left(s_s, t)
    if t == s_s[key]:
        ans += 1

print(ans)








