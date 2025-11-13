
// gcc -O2 ewa_exam.c -o ewa_exam_ef25v1

/*=== Standard C library: ===============================================================
=======================================================================================*/

#define _CRT_SECURE_NO_WARNINGS // Cannot bother with this...
#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <time.h>
#include <errno.h>
// #include <unistd.h>

/* Function MAIN ----------------------------------------------------------------------------------------------------------------

 Project     : Eastwill Assistant (EWA) - Exam assistant for ETH2100 (frontend)
 Author      : Bengt Østby
 Revision    : 1.0
 Description :

-------------------------------------------------------------------------------------------------------------------------------*/

int main(int argc, char *argv[]) {
   int iRetCode = 0;
   FILE *fCandidate = NULL;
   int iNumValid = 1;
   char szBuffer[16] = {0};
   int iCandidateNumber = 0;

   // Open and verify the candidate number file:

   fCandidate = fopen("candidate.txt", "r");
   if (fCandidate == NULL) {
      printf("\r\nfopen(candidate.txt) failed with %i", errno);
      iNumValid = 0;
   }
   else {
      iRetCode = fread(szBuffer, 1, sizeof(szBuffer) - 1, fCandidate);
      if (iRetCode == 0) {
         printf("\r\nfread(candidate.txt) failed with %i", errno);
         iNumValid = 0;
      }
      else {
         for (int i = 0; szBuffer[i] != 0 && i < 16; i++) {
            if (szBuffer[i] < '0' || szBuffer[i] > '9') {
               printf("\r\nfread(candidate.txt) failed with '%s'", szBuffer);
               iNumValid = 0;
               break;
            }
         }
         if (iNumValid == 1) {
            iCandidateNumber = atoi(szBuffer);
         }
      }
      fclose(fCandidate);
   }

   if (iNumValid == 0 || iCandidateNumber == 0) {
      fCandidate = fopen("candidate.txt", "w");
      if (fCandidate == NULL) {
         printf("\r\nfopen(candidate.txt, w) failed with %i", errno);
         iNumValid = 0;
      }
      else {
         iRetCode = fwrite("NOTSET", 6, 1, fCandidate);
         if (iRetCode == 0) {
            printf("\r\nfwrite(candidate.txt) failed with %i", errno);
            iNumValid = 0;
         }
         fclose(fCandidate);
      }
   }

   // Restart the background process that will open a random server port:

   iRetCode = system("systemctl stop ewa_exam.service");
   if (iRetCode == -1) {
      printf("\r\nsystem(stop) failed with %i", errno);
   }
   if (iRetCode == -1) {
      iRetCode = system("systemctl start ewa_exam.service");
   }

   // TODO: What happens if the user connects to the port using telnet instead of http get? That could reveal
   // that the user could send a LOGIN command using the credentials root:root opening the remote interface.
   // This could be a security vulnerability and must be tested more before release...

   return 0;
}



