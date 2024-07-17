
n = int(input())
tss = []
for _ in range(n):
    tss.append(list(input()))



for i in range(n - 2, -1, -1):
    for k in range(1, 2 * n - 2):
        if tss[i + 1][k - 1] == 'X' or tss[i + 1][k] == 'X' or tss[i + 1][k + 1] == 'X':
            if tss[i][k] == '#':
                tss[i][k] = 'X'


for i in range(n):
    print(''.join(tss[i]))
