import re

n, m = list(map(int, input().split()))

# TODO anki
anss = ['0' for _ in range(0, n)]
anss[0] = '1'

# 矛盾していないかのチェック
checked = {}
for _ in range(0, m):
    s, c = list(map(int, input().split()))
    anss[s - 1] = str(c)

    # checked
    if (s in checked) and (checked[s] != c):
        print(-1)
        exit()

    checked[s] = c

# 000を0つに
ans = ''.join(anss)
ans = re.sub('^0*', '', ans)
if ans == '':
    if n == 1:
        ans = '0'
    else:
        ans = '-1'

if m == 0 and n == 1:
    ans = 0


print(ans)

