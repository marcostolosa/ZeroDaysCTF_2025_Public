#!/usr/bin/env python3

from random import Random
import os

rand = Random(os.urandom(32))

for i in range(4):
    print(rand.get_random_number())

ans = input("Enter the next random number: ")
if rand.get_random_number() == int(ans):
    print(open("/flag.txt").read())