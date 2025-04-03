
n = int(input())
a_s = list(map(int, input().split()))

dists = {}
for a in a_s:
    if a in dists:
        dists[a] += 1
    else:
        dists[a] = 1

sum = 0
for key, value in dists.items():
    sum += int(value * (value - 1) / 2)

for a in a_s:
    value = dists[a]
    target_pre = int(value * (value - 1) / 2)
    target_cur = int((value - 1) * (value - 2) / 2)
    print(sum - target_pre + target_cur)
