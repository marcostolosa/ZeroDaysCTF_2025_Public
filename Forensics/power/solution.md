While you can utilize tools like chatgpt to solve this quickly, its better to do it manually since its not that obfuscated. Looking at the code all its doing is, base64 decoding the blob and decompressing the stream. This is very common in the real world and has been utilized by many threat groups to avoid detection.

![Screenshot from 2025-03-21 08-15-06](https://github.com/user-attachments/assets/ecfc4ed8-4f94-46ef-8ca7-1c8c5741dd27)

Once we use cyberchef we get the full plaintext of the original script, we can see that theres a pastebin link with a hex string. If we take that hex string and xor it with a key of 0xdf we will get the password to the pastebink link, and get the flag.
