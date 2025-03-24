from base64 import b64encode
import binascii

FLAG = "ZeroDays{fake_flag_for_testing}"

def encode(s):
    s = "".join([chr(ord(x)+3) for x in s])
    s = b64encode(s.encode()).decode()[::-1]
    s = "".join([chr(ord(s[i])+i) for i in range(len(s))])
    s = binascii.hexlify(s.encode()).decode()
    s = s[len(s)//2:] + s[:len(s)//2]
    return s


print(encode(FLAG)) # 51c28053c29955c286c28d6f7ec28a53c28372c291c297c291c299c29261c299c289c28b3d42717a724b4e617e63526d75c2857c70c281636977c2815f6d7ac29163c2877fc29467
