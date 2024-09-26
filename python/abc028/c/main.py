
stdin = input()
n_s = stdin.split()


dists = {}
for i in n_s:
    for j in n_s:
        for k in n_s:
            if i == j or j == k or k == i:
                continue
            sum = int(i) + int(j) + int(k)
            dists[sum] = True

ans = list(dists.keys())
ans.sort(reverse = True)
print(ans[2])


