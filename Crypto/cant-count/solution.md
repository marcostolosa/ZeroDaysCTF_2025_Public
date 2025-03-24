# solution

Since it is CTR mode, we can just XOR to solve this.

```python
from pwn import *

user = "guest_38915"
token = "432e29258246981299696fee8e31ca367f71b8"
spoof = "admin"

user = user.encode()
spoof = spoof.encode()
token = binascii.unhexlify(token)

x = xor(user, spoof)

c = token[8:]
nonce = token[:8]

new_token = nonce + xor(c, x)[:len(spoof)]

print(new_token.hex())
```