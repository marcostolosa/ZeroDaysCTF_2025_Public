#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <stdint.h>
#include <unistd.h>



void win() {
    FILE *file_ptr;
    char ch;
    file_ptr = fopen("flag.txt", "r");

    if (NULL == file_ptr) {
        printf("Error opening flag, contact an admin \n");
          exit(0);
    }
    while ((ch = fgetc(file_ptr)) != EOF) {
        printf("%c", ch);
    }
    fclose(file_ptr);
}

void vuln() {
    char buffer[32];
    
    printf("Deacon's first overflow!\n\n");
    printf("Buffer size: %lu bytes\n", sizeof(buffer));
    printf("You need to overwrite it with: %p\n", (void *)win);
    printf("(this is the \"win\" function)\n");
    printf("The goal is to overwrite RIP (the Instruction Pointer).\n");
    printf("To do this, you need to send enough data to:\n");
    printf("  1. Fill the buffer completely (%lu bytes)\n", sizeof(buffer));
    printf("  2. Overwrite the RBP (8 bytes)\n");
    printf("  3. Then add the address of the 'win' function shown above\n");
    printf("\nEnter your input: ");
    gets(buffer);

    printf("\nIf you see this message, your overwrite did not work.\n");
}

int main() {
    setbuf(stdout, NULL);
    vuln();
    return 0;
}
