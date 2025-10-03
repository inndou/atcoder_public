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


ll calculateGcd(ll x, ll y) {
    if (y == 0) return x;
    return calculateGcd(y, x % y);
}
ll calculateLcd(ll x, ll y) {
    return (x / calculateGcd(x, y)) * y;
}


int main() {
	ll n;
	std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	ll as[n];
	for(ll i = 0; i < n; i++) {
		std::cin >> as[i];
	}

    ll ans = as[0];
    for (ll i = 1; i < n; i++) {
        ans = calculateLcd(ans, as[i]);
    }
    cout << ans << endl;
}

