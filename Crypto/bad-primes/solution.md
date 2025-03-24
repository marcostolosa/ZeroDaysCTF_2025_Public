# solution

We can see that occasionally p and/or q will be composite. In that case, we should be able to factorize it with some ease. Then, we just solve for multi-prime RSA.

```python
from Crypto.Util.number import *
from pwn import *
from sympy import factorint

p = remote("localhost", 2506)
n = int(p.recvline().strip().split(b" = ")[1].decode())
c = int(p.recvline().strip().split(b" = ")[1].decode())
e = 0x1337
    
print(f"{n = }")
print(f"{c = }")

factorization = factorint(n)
print(f"Factorization: {factorization}")

phi = 1
for prime, exponent in factorization.items():
    phi *= (prime ** exponent) - (prime ** (exponent - 1))

print(f"{phi = }")

d = pow(e, -1, phi)
plaintext = pow(c, d, n)
flag = long_to_bytes(plaintext)
print(f"Flag: {flag}")

```