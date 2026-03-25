// #include <iostream>
#include <bits/stdc++.h>
#include <atcoder/all>
using namespace std;
using namespace atcoder;

using ll   = long long;
using vi   = vector<int>;
using vll  = vector<ll>;
using pii  = pair<int,int>;
using pll  = pair<ll,ll>;

#define rep(i,n)       for(int i = 0; i < (int)(n); ++i)

bool isPrime(long n) {
    if (n <= 1) return false;
    for (long i = 2; i * i <= n; i++) {
        if (n % i == 0) {
            return false;
        }
    }

    return true;
}

vector<long> generatePrimes(long n) {
    vector<long> primes;
    for (long i = 2; i <= n; i++) {
        if (isPrime(i) == true) {
            primes.push_back(i);
        }
    }
    return primes;
}

map<long, long> primeFactorization(long n) {
    map<long, long> factors;
    vector<long> primes = generatePrimes(sqrt(n) + 1);
    for (long prime: primes) {
        while (n % prime == 0) {
            n /= prime;
            factors[prime]++;
        }
    }

    if (n != 1) {
        factors[n]++;
    }

    return factors;
}

int main() {
	long n;
	std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }
    // vector<int> primes = generatePrimes(5);
    // for (auto prime: primes) {
    //     cout << prime << endl;
    // }
    // cout << endl;

    map<long, long> factors = primeFactorization(n);
    vector<long> anss;
    for (const auto& pair : factors) {
        for (long i = 0; i < pair.second; i++) {
            anss.push_back(pair.first);
        }
    }

    for (long i = 0; i < anss.size(); i++) {
        cout << anss[i];
        if (i != anss.size() - 1)
        {
            cout << " ";
        } else
        {
            cout << endl;
        }
    }
}

