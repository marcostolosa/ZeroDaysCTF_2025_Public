#!/usr/bin/env python3
import base64
import pickle
import random
import sys

WORDS = [
    "Father Ted Crilly",
    "Father Dougal McGuire",
    "Father Jack Hackett",
    "Father Larry Duff",
    "Father Damo Lennon",
    "Father Noel Furlong",
    "Father Paul Stone",
    "Father Austin Purcell",
    "Father Billy O'Dwyer",
    "Father Dick Byrne"
]

for i in range(100):
    priest = random.choice(WORDS)
    print(base64.b64encode(pickle.dumps(priest)).decode())
    inp = input(">>> ")
    if inp != priest:
        print(f"That wasn't who the pickle belonged to!")
        sys.exit(0)

print("gASVSQAAAAAAAACMCndlYmJyb3dzZXKUjARvcGVulJOUjCtodHRwczovL3d3dy55b3V0dWJlLmNvbS93YXRjaD92PXh2RlpqbzVQZ0cwlIWUUpQu")
print(open("/flag.txt").read())