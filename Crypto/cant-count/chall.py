#!/usr/bin/env python3

from Crypto.Cipher import AES
from Crypto.Util import Counter
import binascii
import os
import random

KEY = os.urandom(16)
FLAG = open("/flag.txt").read()

def encrypt(plaintext, key=KEY):
    nonce = os.urandom(8)
    print(nonce)
    counter = Counter.new(64, prefix=nonce, initial_value=1)
    cipher = AES.new(key, AES.MODE_CTR, counter=counter)
    ciphertext = cipher.encrypt(plaintext.encode())
    print(ciphertext)
    return nonce + ciphertext

def decrypt(ciphertext, key=KEY):
    nonce = ciphertext[:8]
    encrypted_data = ciphertext[8:]
    counter = Counter.new(64, prefix=nonce, initial_value=1)
    cipher = AES.new(key, AES.MODE_CTR, counter=counter)
    plaintext = cipher.decrypt(encrypted_data)
    return plaintext.decode()

print("""
1. Get Token
2. Authenticate
""")

while True:
    option = input("> ")
    if option == "1":
        user = f"guest_{random.randint(10000, 99999)}"
        print(f"Token ({user}): {encrypt(user).hex()}")
    elif option == "2":
        token = input("Token: ")
        try:
            user = decrypt(binascii.unhexlify(token))
            print(f"Welcome, {user}")
            if user == "admin":
                print(FLAG)
        except ValueError:
            print("Invalid token")
    else:
        print("Invalid option")


