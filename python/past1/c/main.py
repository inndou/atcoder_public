
s = input()

ss = s.split(' ')
ss = (list(map(int, ss)))

ss.sort(reverse = True)
print(ss[2])
