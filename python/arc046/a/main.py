
n = int(input())


count = 0
for i in range(1, 555556):
    iis = list(str(i))
    chars = {}
    for char in iis:
        if char in chars:
            chars[char] += 1
        else:
            chars[char] = 1

    if len(chars) == 1:
        count += 1
        if count == n:
            print(i)
            exit()



