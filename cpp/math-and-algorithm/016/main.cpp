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

long calculateGcd(long x, long y) {
    if (y == 0) return x;
    // return gcd(y, x % y);
    return calculateGcd(y, x % y);
}


#define rep(i,n)       for(int i = 0; i < (int)(n); ++i)

int main() {
	long n;
	std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	long as[n];
    for(int i = 0; i < n; i++) {
        std::cin >> as[i];
    }

    long ans = as[0];

	for(long i = 1; i < n; i++) {
        // cout << ans << endl;
	    ans = calculateGcd(ans, as[i]);
	}

    cout << ans << endl;



}


















