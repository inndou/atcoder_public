
s = input()

ss = list(s)

dists = {'a': 0, 'b': 0, 'c': 0}
for i in range(0, len(s)):
    dists[s[i]] = dists[s[i]] + 1

if(dists['a'] > dists['b'] and dists['a'] > dists['c']):
    print('a')
elif(dists['b'] > dists['a'] and dists['b'] > dists['c']):
    print('b')
else:
    print('c')