#!/usr/bin/env python3

from Crypto.Util.number import *
import secrets

FLAG = open("/flag.txt", "rb").read()

def primality_test(n):
    if n % 2 == 0:
        return False
    
    for i in range(3, 10000000, 2):
        if n % i == 0:
            return False
    return True

p = secrets.randbits(64)
q = secrets.randbits(64)

while not primality_test(p):
    p = secrets.randbits(64)

while not primality_test(q):
    q = secrets.randbits(64)

N = p*q
e = 0x1337

m = bytes_to_long(FLAG)

c = pow(m, e, N)

print(f"{N = }")
print(f"{c = }")
