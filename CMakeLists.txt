cmake_minimum_required(VERSION 3.29)
project(atcoder)

set(CMAKE_CXX_STANDARD 14)

include_directories(
        /usr/include/c++/11
        /usr/include/c++/11/x86_64-redhat-linux
        /usr/include/c++/11/backward
        /usr/lib/gcc/x86_64-redhat-linux/11/include
        /usr/local/include
        /usr/include
)

add_executable(atcoder
        cpp/abc043/b/main.cpp
        cpp/abc043/b/main.cpp
        cpp/abc090/c/main.cpp)
