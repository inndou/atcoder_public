

s = input()
a, b, c = s.split(" ")

hasAns = False;
for i in range(1, 1000):
    if(i * int(c) >= int(a) and i * int(c) <= int(b)):
        print(i * int(c))
        hasAns = True
        break

if(hasAns == False):
    print(-1)