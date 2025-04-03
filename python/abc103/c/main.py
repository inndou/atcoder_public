
n = input()
a_s = map(int, input().split())

ans = 0
for i in a_s:
    ans += i - 1

print(ans)
