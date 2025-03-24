#include <stdio.h>
#include <string.h>
#include <stdlib.h>

// remote setup
__attribute__((constructor)) void setup() {
    setbuf(stdin, NULL);
    setbuf(stdout, NULL);
    setbuf(stderr, NULL);
}

void flag() {
    printf("Mrs Doyle: Ah I knew you'd have a drop Father. Have this as well:");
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


void tea() {
    char response[5] = "no";
    char input[12];

    printf("Mrs Doyle: Who's for Tea?\n");
    printf("Father Ted: I'm Fine Mrs Doyle\n");
    printf("Mrs Doyle: You won't have a cup?\n");
    printf("Father Ted: Ah, no thanks Mrs Doyle. I won't have a cup.\n");

    printf("Mrs Doyle: ");

    gets(input);

    if (strstr(input, "Ah go on") != NULL) {
        printf("Father Ted: %s\n", response);
    } else {
        exit(0);
    }

    if (strcmp(response, "yes") == 0) {
        flag();
    } else {
        exit(0);
    }
}

int main() {
    tea();
    return 0;
}
