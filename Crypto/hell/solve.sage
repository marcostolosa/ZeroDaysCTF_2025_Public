# Given Diffie–Hellman public values:
A = 74040273562757706059922540975582869468
B = 169471761424367653227245339172979476428
g = 2
p = 254711825677440355286083340460270500460

print("p =", p)

# Factorize p using Sage’s native factorization
factors = factor(p)
print("Factors of p:", factors)

# Extract the odd prime factors (ignoring the factor 2)
odd_primes = [prime for prime, exp in factors if prime != 2]
print("Odd prime factors of p:", odd_primes)

# For each odd prime q, we want to solve:
#       2^a ≡ A (mod q)
# Note: In GF(q) the multiplicative group has order q-1.
residues = []   # will hold our solutions: a ≡ x (mod (q-1))
moduli  = []   # corresponding moduli: (q-1)

print("\nComputing discrete logs modulo each odd prime factor using native discrete_log:")
for q in odd_primes:
    modulus_for_log = q - 1
    # Work modulo q:
    h_mod = A % q
    F = GF(q)
    # Use Sage's native discrete_log to solve for x in F: 2^x = h_mod.
    x = discrete_log(F(h_mod), F(g), ord=modulus_for_log)
    print(f"  For q = {q}: 2^a ≡ {h_mod} (mod {q}) => a ≡ {x} (mod {modulus_for_log})")
    residues.append(x)
    moduli.append(modulus_for_log)

# Combine the congruences using the Chinese Remainder Theorem
a_odd = crt(residues, moduli)
lcm_mod = lcm(moduli)
print("\nCombined solution from odd factors:")
print(f"  a ≡ {a_odd} (mod {lcm_mod})")

# The factor 2^5 (i.e. modulo 32) imposes that for any a ≥ 5, 2^a ≡ 0 (mod 32).
# We simply require that our recovered exponent a is at least 5.
a_candidate = a_odd
while a_candidate < 5:
    a_candidate += lcm_mod
a = a_candidate
print("\nRecovered secret exponent a =", a)

# Finally, compute the shared key as B^a mod p:
shared_key = power_mod(B, a, p)
print("\nRecovered shared key =", shared_key)

from Crypto.Util.number import *
from pwn import *

key = long_to_bytes(shared_key)
flag = xor(b'H\xa8,q\x99h\tX\xa8Z.F\xb2\xfd\x07\x1d}\xb8\x01r\xb4b\x15t\xb2r"F\xae\xc67\x02M\xb9;\x7f\x82o\x11_\xbbH3\x0c\xa3', key)

print(flag)