# solution

We basically just reverse the encoding:

```python
"".join([chr(ord(char)-3) for char in "gulqnbgulqn$"])
```