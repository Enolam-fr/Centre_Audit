import ollama
from pathlib import Path

import moteur_deterministe


""" Lister tous les fichiers à auditer """

chemin = "../Cible/src"
#Traduction en type Path
mon_chemin = Path(chemin)
liste_fichier_php = {} # Dictionnaire avec en clé le nom du fichier et sa valeur qui est son chemin.

for fichiers in mon_chemin.iterdir():
    liste_fichier_php[fichiers.name] = str(mon_chemin / fichiers.name)

print("Liste de tous les fichiers à auditer : \n\n")

print(liste_fichier_php)

print("\n")

print("Code du fichier login.php \n\n")
#Ouverture du fichier login.php
with open(liste_fichier_php['login.php'], "r", encoding="utf-8") as f:
    contenu = f.read()
print(contenu)

print("Attente de la réponse de l'IA : \n\n")
réponse = ollama.chat(
    model="pentester_4_0",
    messages=[{
        "role" : "user",
        "content" : contenu
    }]
)
print("Question posée :")
print(réponse["message"]["content"])