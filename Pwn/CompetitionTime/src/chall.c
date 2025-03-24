#include <stdio.h>
#include <stdlib.h>
#include <time.h>
#include <unistd.h>
#include <string.h>

#define MAX_WINS 100

__attribute__((constructor)) void setup() {
    setbuf(stdin, NULL);
    setbuf(stdout, NULL);
    setbuf(stderr, NULL);
}

int wins = 0;

void print_flag() {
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

int flipcoin() {
    time_t current_time = time(NULL);
    int k = 0x543344;
    unsigned int seed = current_time ^ k;
    srand(seed);
    return rand() % 2;1
}

void play_game() {
    char choice;
    int coin_flip;
    
    while (wins < MAX_WINS) {
        printf("Round %d - Predict Dougal's choice (heads/tails): ", wins + 1);
        scanf(" %c", &choice);
        
        int t_choice = (choice == 'h' || choice == 'H') ? 0 : 1;
        
        coin_flip = flipcoin();
        
        const char* result_str = (coin_flip == 0) ? "heads" : "tails";
        
        if (t_choice == coin_flip) {
            wins++;
            printf("Dougal: %s\n", result_str);
            printf("Dougal: \"Ah Ted, that's %d times in a row now! This is no fun anymore.\"\n", wins);
            printf("You have %d consecutive wins.\n\n", wins);
        } else {
            printf("Dougal: %s\n", result_str);
            printf("Dougal: \"Ha! I win this one, Ted! I'm going to be a great Elvis!\"\n");
            printf("Ted: \"That's just beginner's luck, Dougal.\"\n");
            printf("Game over after %d consecutive wins.\n\n", wins);
            exit(0);
        }
        sleep(1);
    }
    
    print_flag();
}

int main() {
    printf("'All Priests Look-Alike Competition'!\n\n");
    printf("You must predict what side Dougal wants 100 times in a row to win.\n");
    play_game();
    return 0;
}
