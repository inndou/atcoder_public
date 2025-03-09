#include <iostream>

int main() {
	// int n;
	// std::cin >> n;
	 int n;
	 std::cin >> n;
	 int as[n];
	 for(int i = 0; i < n; i++) {
        int tmp;
	 	std::cin >> tmp;
        if(tmp == 0) {
            as[i] = -1;
        } else {
          	as[i] = 1;
        }
	 }
	 int q;
	 std::cin >> q;

     int a_cums[n + 1];
     a_cums[0] = 0;
     for(int i = 1; i < n + 1; i++) {
      	a_cums[i] = a_cums[i - 1] + as[i - 1];
     }

	 for(int i = 0; i < q; i++) {
         int l, r;
         std::cin >> l >> r;
         if(a_cums[r] - a_cums[l - 1] > 0) {
           std::cout << "win" << std::endl;
           } else if(a_cums[r] - a_cums[l - 1] == 0) {
             std::cout << "draw" << std::endl;
             } else {
             std::cout << "lose" << std::endl;
             }
     }

}

