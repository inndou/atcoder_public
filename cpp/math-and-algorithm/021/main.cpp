// #include <iostream>
#include <bits/stdc++.h>
// #include <atcoder/all>
using namespace std;
// using namespace atcoder;

using ll   = long long;
using vi   = vector<int>;
using vll  = vector<ll>;
using pii  = pair<int,int>;
using pll  = pair<ll,ll>;

#define rep(i,n)       for(int i = 0; i < (int)(n); ++i)


ll factorial(ll n) {
    if (n == 0) return 1;

    ll ret = 1;
    while (n > 0) {
        ret = ret * n;
        n -= 1;
    }
    return ret;
    // if (n == 0) return 1;
    // return n * factorial(n - 1);
}


int main() {
	// int n;
	// std::cin >> n;
	ll n, r;
	std::cin >> n >> r;
	// int as[n];
	// for(int i = 0; i < n; i++) {
	// 	std::cin >> as[i];
	// }


    ll a = factorial(n);
    ll b = factorial(r);
    ll c = factorial(n - r);

    ll ans =  a / b / c;
    cout << ans << endl;
}

