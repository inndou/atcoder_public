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

int main() {
	// int n;
	// std::cin >> n;
	ll n;
	std::cin >> n;
    vector<ll> a_map(100001, 0);
	ll as[n];
	for(ll i = 0; i < n; i++) {
		std::cin >> as[i];
	    a_map[as[i]]++;
	}

    ll ans = 0;
    for (ll i = 0; i <= 50000; i++) {
        ll tmp = a_map[100000 - i];
        if (tmp != 0 || (a_map[i] != 0))
        {
            char hoge = 'a';
        }
        if (i == 50000) {
            ans += tmp * (a_map[i] - 1) / 2;
        } else
        {
            ans += tmp * a_map[i];
        }
    }
    cout << ans << endl;
}










