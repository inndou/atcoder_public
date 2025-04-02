
s = input()
ss = list(s)
t = input()
ts = list(t)


if(s == t):
    print('Yes')
    exit()

for i in range(len(s)):
    if(i == 0):
        continue

    hoge = ss.copy()
    hoge[i], hoge[i-1] = hoge[i-1], hoge[i]
    if(''.join(hoge) == t):
        print('Yes')
        exit()

print('No')






