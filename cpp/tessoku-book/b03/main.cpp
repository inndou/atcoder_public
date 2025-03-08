#include <iostream>

int main() {
	 int n;
	 std::cin >> n;
	// int n, m;
	// std::cin >> n >> m;
	 int as[n];
	 for(int i = 0; i < n; i++) {
	 	std::cin >> as[i];
	 }

     for(int i = 0; i < n; i++) {
     	for(int j = 0; j < n; j++) {
     		for(int k = 0; k < n; k++) {
                  if(
                      as[i] == as[j]
                      || as[i] == as[k]
                      || as[j] == as[k]
                  ) {
                    continue;
                  }
                  if(
                      as[i] + as[j] + as[k] == 1000
                  ) {
                    std::cout << "Yes" << std::endl;
                    return 0;
                  }

            }
        }
     }

                    std::cout << "No" << std::endl;
}

