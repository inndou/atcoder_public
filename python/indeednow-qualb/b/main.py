
s = input()
t = input()

for i in range(0, len(s)):
    tmp = s[len(s) - i:] + s[0:len(s) - i]

    if t == tmp:
        print(i)
        exit()

print(-1)

