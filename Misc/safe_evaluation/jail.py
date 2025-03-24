#!/usr/bin/env python3

from safe_evaluation import Evaluator

evaluator = Evaluator()

while True:
    inp = input(">>> ")
    try:
        e = evaluator.solve(inp)
        print(e) if e != None else ""
    except Exception as e:
        print(e)
