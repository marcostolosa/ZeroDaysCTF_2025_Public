# solution

Literally ChatGPT

```python
from base64 import b64decode
import binascii

def decode(s):
    # Reverse the last step (split hex string and swap halves)
    half = len(s) // 2
    s = s[half:] + s[:half]
    
    # Convert from hex to ASCII
    s = binascii.unhexlify(s).decode()
    
    # Reverse the shifting of characters based on index
    s = "".join([chr(ord(s[i]) - i) for i in range(len(s))])
    
    # Reverse the Base64 reversal
    s = b64decode(s[::-1]).decode()
    
    # Reverse the character shifting (+3 was added initially)
    s = "".join([chr(ord(x) - 3) for x in s])
    
    return s

encoded_flag = "51c28053c29955c286c28d6f7ec28a53c28372c291c297c291c299c29261c299c289c28b3d42717a724b4e617e63526d75c2857c70c281636977c2815f6d7ac29163c2877fc29467"
print(decode(encoded_flag))
```