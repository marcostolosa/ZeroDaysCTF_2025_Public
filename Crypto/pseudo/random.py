import hashlib
import struct

class Random:
    def __init__(self, seed: str):
        self.seed = seed
        self.state = self._generate_next_hash(self.seed)
        self.num_generated = 0

    def _generate_next_hash(self, input_bytes: bytes) -> bytes:
        """
        Generate the next SHA256 hash from the input bytes.
        """
        return hashlib.sha256(input_bytes).digest()

    def _get_next_bytes(self, hash_data: bytes, count: int) -> bytes:
        """
        Extract 8 bytes from the hash to be used as a random number.
        """
        idx = 8*count
        return hash_data[idx:idx+8]

    def _update_state(self) -> None:
        """
        Rehash the current state after 4 numbers have been generated.
        """
        self.state = self._generate_next_hash(self.state)
        self.num_generated = 0

    def get_random_number(self) -> int:
        """
        Returns a random number generated from the current state.
        Each number is 8 bytes (64 bits) from the SHA256 hash.
        """
        if self.num_generated == 4:
            self._update_state()

        random_bytes = self._get_next_bytes(self.state, self.num_generated)
        
        self.num_generated += 1

        random_number = struct.unpack('>Q', random_bytes)[0]
        
        return random_number
