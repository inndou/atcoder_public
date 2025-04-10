#include <iostream>
#include <vector>

bool isPrime(int n) {
    for (int i = 2; i * i <= n; i++) {
        if (n % i == 0)
        {
            return false;
        }
    }
    return true;
}


void elatos(int n) {
	std::vector<bool> is_primes(n + 1, true);
    is_primes[0] = false;
    is_primes[1] = false;
    for(int i = 2; i * i <= n; i++) {
        if (is_primes[i] == false) continue;
        if(isPrime(i) == true) {
            for(int j = i * i; j <= n; j += i) {
                is_primes[j] = false;
            }
        }
    }

    for(int i = 0; i <= n; i++) {
        if(is_primes[i] == true) {
            std::cout << i << std::endl;
        }
    }
}

int main() {
	int n;
	std::cin >> n;

    elatos(n);
}

