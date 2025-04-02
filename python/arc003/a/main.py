
n = input()
tau = input()
tau = tau.replace('A', '4')
tau = tau.replace('B', '3')
tau = tau.replace('C', '2')
tau = tau.replace('D', '1')
tau = tau.replace('F', '0')

sum = 0
for i in range(0, len(tau)):
    sum += int(tau[i])

print(sum / len(tau))
