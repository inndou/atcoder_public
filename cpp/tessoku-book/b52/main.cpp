#include <iostream>
#include <queue>

int main() {
	// int n;
	// std::cin >> n;
	 int n, x;
	 std::cin >> n >> x;
	 char as[n];
	 for(int i = 0; i < n; i++) {
	 	std::cin >> as[i];
	 }

     std::queue<int> que;
     que.push(x - 1);
     as[x - 1] = '@';

     while(que.size() > 0) {
         int pos = que.front();
         que.pop();
         if(as[pos + 1] == '.') {
            as[pos + 1] = '@';
            que.push(pos + 1);
         }
         if(as[pos - 1] == '.') {
            as[pos - 1] = '@';
            que.push(pos - 1);
         }
     }

	 for(int i = 0; i < n; i++) {
	 	std::cout << as[i];
	 }
     std::cout << std::endl;
}

