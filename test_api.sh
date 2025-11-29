#!/bin/bash

BASE_URL="http://127.0.0.1:8000/api"

echo "=== TESTS API BANCAIRE ==="
echo ""

echo "1. Creation d'Alexandre Ndour"
curl -s -X POST $BASE_URL/users \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"prenom":"Alexandre","nom":"Ndour","email":"alexandre.ndour@test.com","password":"password123"}' | jq .
echo ""

echo "2. Creation d'Albert Ndour"
curl -s -X POST $BASE_URL/users \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"prenom":"Albert","nom":"Ndour","email":"albert.ndour@test.com","password":"password123"}' | jq .
echo ""

echo "3. Creation de Mactar Ndiaye"
curl -s -X POST $BASE_URL/users \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"prenom":"Mactar","nom":"Ndiaye","email":"mactar.ndiaye@test.com","password":"password123"}' | jq .
echo ""

echo "4. Creation d'Abdou Aziz"
curl -s -X POST $BASE_URL/users \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"prenom":"Abdou","nom":"Aziz","email":"abdou.aziz@test.com","password":"password123"}' | jq .
echo ""

echo "5. Activation d'Alexandre Ndour"
curl -s -X PUT $BASE_URL/users/1/statut \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"active":true}' | jq .
echo ""

echo "6. Activation d'Albert Ndour"
curl -s -X PUT $BASE_URL/users/2/statut \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"active":true}' | jq .
echo ""

echo "7. Depot de 2000 pour Alexandre Ndour"
curl -s -X POST $BASE_URL/transactions/depot \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"user_id":1,"montant":2000}' | jq .
echo ""

echo "8. Depot de 1500 pour Albert Ndour"
curl -s -X POST $BASE_URL/transactions/depot \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"user_id":2,"montant":1500}' | jq .
echo ""

echo "9. Creation contact Mactar Ndiaye pour Alexandre Ndour"
curl -s -X POST $BASE_URL/contacts \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"prenom":"Mactar","nom":"Ndiaye","email":"mactar.ndiaye@test.com","iban":"SN1111111111111","user_id":1}' | jq .
echo ""

echo "10. Creation contact Abdou Aziz pour Alexandre Ndour"
curl -s -X POST $BASE_URL/contacts \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"prenom":"Abdou","nom":"Aziz","email":"abdou.aziz@test.com","iban":"SN2222222222222","user_id":1}' | jq .
echo ""

echo "11. Transfert de 500 d'Alexandre vers Mactar"
curl -s -X POST $BASE_URL/transactions/transfert \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"user_id":1,"montant":500,"destination_iban":"SN1111111111111"}' | jq .
echo ""

echo "12. Transfert de 300 d'Alexandre vers Abdou"
curl -s -X POST $BASE_URL/transactions/transfert \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"user_id":1,"montant":300,"destination_iban":"SN2222222222222"}' | jq .
echo ""

echo "13. Test contrainte solde insuffisant"
curl -s -X POST $BASE_URL/transactions/transfert \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"user_id":1,"montant":5000,"destination_iban":"SN1111111111111"}' | jq .
echo ""

echo "14. Solde d'Alexandre Ndour"
curl -s -X GET $BASE_URL/transactions/1/solde | jq .
echo ""

echo "15. Solde d'Albert Ndour"
curl -s -X GET $BASE_URL/transactions/2/solde | jq .
echo ""

echo "16. Liste utilisateurs actifs"
curl -s -X GET $BASE_URL/users/actif | jq .
echo ""

echo "17. Contacts d'Alexandre Ndour"
curl -s -X GET $BASE_URL/contacts/user/1 | jq .
echo ""

echo "18. Toutes les transactions depot d'Alexandre"
curl -s -X GET $BASE_URL/transactions/1/depot | jq .
echo ""

echo "19. Toutes les transactions transfert d'Alexandre"
curl -s -X GET $BASE_URL/transactions/1/transfert | jq .
echo ""

echo "=== TESTS TERMINES ==="