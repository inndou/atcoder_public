
# import pydevd_pycharm
# pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

n, k = map(int, input().split())
s_s = []
for _ in range(n):
    s = input().strip()
    s_s.append(s)

ans_max = 0
for i in range(1 << n):
    dists = {}
    for key, s in enumerate(s_s):
        if (i & (1 << key)) == 0:
            continue

        dist_set = set()
        for j in range(len(s)):
            dist_set.add(s[j])

        for c in dist_set:
            if c in dists:
                dists[c] += 1
            else:
                dists[c] = 1

    ans = 0
    for key, value in dists.items():
        if value == k:
            ans += 1

    ans_max = max(ans, ans_max)

print(ans_max)



