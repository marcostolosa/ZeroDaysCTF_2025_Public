from Crypto.Util.number import *
from pwn import *

from flag import FLAG

t = getPrime(64) # Ted generates a random prime number
d = getPrime(64) # Dougal generates a random prime number

g = 2 # We can see over the wire that they have agreed on a generator
p = getPrime(128)-1 # They have agreed on a modulus

T = pow(g, t, p) # Ted generates his public key
D = pow(g, d, p) # Dougal generates his public key

print(f"{T = }") # Ted's public key
print(f"{D = }") # Dougal's public key
print(f"{g = }") # The generator
print(f"{p = }") # The modulus

ted_secret = pow(T, d, p) # Ted computes the shared secret
dougal_secret = pow(D, t, p) # Dougal computes the shared secret

assert ted_secret == dougal_secret # They should be the same

key = long_to_bytes(ted_secret) # The shared secret is the key

print(xor(FLAG, key)) # Encrypt the flag with the key
