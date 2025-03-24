#include <stdio.h>
#include <stdlib.h>
#include <string.h>

__attribute__((constructor)) void setup() {
    setbuf(stdin, NULL);
    setbuf(stdout, NULL);
    setbuf(stderr, NULL);
}

void win() {
    system("/bin/sh\x00");
}

char* letter = NULL;
char* delivery_addr = NULL;

void write_letter(char* content) {
    if (letter != NULL) {
        free(letter);
        free(delivery_addr);
    }

    letter = malloc(16);
    delivery_addr = malloc(8);
    
    *(void**)delivery_addr = (void*)0xdeadbeef;
    
    strcpy(letter, content);
}

void deliver_letter() {
    if (delivery_addr == NULL) {
        printf("Mrs. Doyle: 'You haven't written a letter yet, Father!'\n");
        return;
    }
    (*(void(*)())*(void**)delivery_addr)();
    free(letter);
    free(delivery_addr);
    letter = NULL;
    delivery_addr = NULL;
}

void show_craggy_menu() {
    printf("\n=== Craggy Island Post Office ===\n");
    printf("1. Write letter to Craggy Island\n");
    printf("2. Deliver the letter\n");
    printf("3. Leave the parish\n");
    printf("Choice: ");
}

int main() {
    char content[100];
    int choice;

    while (1) {
        show_craggy_menu();
        scanf("%d", &choice);
        getchar();

        switch (choice) {
            case 1:
                printf("Father Jack: 'Write the bloody letter!': ");
                fgets(content, sizeof(content), stdin);
                content[strcspn(content, "\n")] = 0;
                write_letter(content);
                break;
            case 2:
                deliver_letter();
                break;
            case 3:
                if (letter != NULL) {
                    free(letter);
                    free(delivery_addr);
                }
                printf("Bishop Brennan: 'Get out of my parish!'\n");
                return 0;
            default:
                printf("Ted: 'That’s not an option, Dougal!'\n");
        }
    }
    
    return 0;
}