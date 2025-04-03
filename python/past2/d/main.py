import re

s = input()

# 作成
a = "abcdefghijklmnopqrstuvwxyz. "
dicts = {}
for i in range(28):
    for j in range(28):
        for k in range(28):
            key = (a[i] + a[j] + a[k]).strip()
            dicts[key] = True

ans = 0
for key, value in dicts.items():
    if key != '' and re.search(key, s):
        ans = ans + 1

print(ans)
