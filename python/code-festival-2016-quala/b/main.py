
n = input()
i_as = list(map(int, input().split()))

ans = 0
checkeds = {}
for i, a in enumerate(i_as):
    if i > a - 1:
        check_value = f'{a - 1}:{i}'
    else:
        check_value = f'{i}:{a - 1}'
    if i == i_as[a - 1] - 1 and check_value not in checkeds:
        ans += 1
        checkeds[check_value] = True



print(ans)

