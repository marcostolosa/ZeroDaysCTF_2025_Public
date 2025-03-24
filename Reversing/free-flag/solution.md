# solution

Just set a breakpoint after the call to `decryptFlag()` but before the `free()` while the flag is on the stack.

Alternatively, reverse the decryption process but that is designed to be as painful as possible.