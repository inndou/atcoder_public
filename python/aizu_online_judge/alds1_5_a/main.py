

n = int(input())
a_s = list(map(int, input().strip().split()))
q = int(input())
m_s = list(map(int, input().strip().split()))

# print(n)
# print(a_s)
# print(q)
# print(m_s)

ans_set = set()
for i in range(1 << n):
    ans = 0
    for j in range(n):
        if ((i >> j) & 1) == 1:
            # print(i, j)
            ans += a_s[j]

    ans_set.add(ans)

# print(ans_set)
for i in m_s:
    if i in ans_set:
        print('yes')
    else:
        print('no')

