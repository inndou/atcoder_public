
n = input()

x, y = n.split('.')
y = int(y)

if 0 <= y and y <= 2:
    print(x + '-')
elif 3 <= y and y <= 6:
    print(x)
else:
    print(x + '+')

