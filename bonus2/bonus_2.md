# Le chiffrement Vernam
> Défi bonus : implémenter le chiffrement de Vernam (masque jetable), théoriquement incassable.

Le codage de Vernam, aussi appelé chiffrement de Vernam ou masque jetable (One-Time Pad, OTP), décrit par Gilbert Vernam chez AT&T en 1917, est un système de chiffrement théorique considéré comme incassable si utilisé correctement. Voici ses principales caractéristiques et principes :

## Principe de base

- **XOR binaire :** Le message en clair (en binaire) est combiné avec une clé aléatoire de même longueur, bit par bit, via une opération XOR (ou addition modulo 2).
Clé unique et aléatoire : La clé doit être aussi longue que le message, totalement aléatoire, et utilisée une seule fois. Si ces conditions sont remplies, le chiffrement est théoriquement inviolable (preuve mathématique de Claude Shannon, 1945, publiée en 1949).
Avantages
- **Sécurité absolue :** Si la clé est vraiment aléatoire, secrète et jamais réutilisée, le message chiffré ne peut pas être cassé, même avec une puissance de calcul infinie.
Simplicité : L'opération XOR est rapide et facile à implémenter.
Inconvénients et défis pratiques
- **Gestion des clés :** La clé doit être aussi longue que le message et transmise de manière sécurisée (problème de distribution des clés).
Réutilisation interdite : Si une clé est réutilisée, le système devient vulnérable : c'est l'attaque dite many-time pad, décrite plus bas.
Génération aléatoire : La clé doit être vraiment aléatoire (pas de générateurs pseudo-aléatoires prévisibles).
Exemple simple
-  **Supposons un message binaire :** 1010 et une clé aléatoire : 1100. Le chiffrement donne :

```txt
1010 (message)
XOR
1100 (clé)
-----
0110 (message chiffré)
```

Pour déchiffrer, on applique à nouveau XOR avec la même clé :

```txt
0110 (chiffré)
XOR
1100 (clé)
-----
1010 (message original)
```

## Applications réelles

Utilisé dans des contextes où la sécurité est critique (ex : communications militaires, diplomatiques). Rarement utilisé en pratique pour le grand public à cause de la difficulté de gestion des clés.

## Limites théoriques

**Preuve de sécurité :** La sécurité repose sur le caractère parfaitement aléatoire de la clé et sur son usage unique. Toute déviation rend le système vulnérable.
Attaques possibles : Si la même clé chiffre deux messages, un XOR des deux chiffrés fait disparaître la clé et ne laisse que le XOR des deux messages en clair, qui se démêle ensuite par analyse statistique : c'est l'attaque many-time pad. Cas réel : le projet VENONA, où le contre-espionnage américain a déchiffré des messages soviétiques dont les masques avaient été réutilisés.
Pourquoi n'est-il pas utilisé partout ?

**La gestion des clés est logistiquement complexe :** il faut générer, stocker et distribuer des clés aussi longues que les messages, sans jamais les réutiliser. C'est pourquoi des algorithmes comme AES (plus pratiques) sont préférés dans la plupart des applications modernes.

## Votre mission

Votre tâche est d'implémenter le chiffrement de Vernam en PHP. Vous devez créer trois fonctions principales :

`generateKey($length`) : génère une clé aléatoire de la longueur spécifiée.
`vernamEncrypt($plaintext, $key)` : prend un message en clair et une clé, puis retourne le message chiffré.
`vernamDecrypt($ciphertext, $key)` : prend un message chiffré et une clé, puis retourne le message en clair.
Pour ce faire, vous allez utiliser https://onlinephp.io/ afin de coder et tester vos fonctions.

Exemples d'utilisation

```php
<?php
function generateKey(int $length): string
{
    // à vous de jouer
}
function vernamEncrypt(string $plaintext, string $key): string
{
    // à vous de jouer
}
function vernamDecrypt(string $ciphertext, string $key): string
{
    // à vous de jouer
}
$plaintext = "HELLO";
$key = generateKey(strlen($plaintext));
$ciphertext = vernamEncrypt($plaintext, $key);
$decrypted = vernamDecrypt($ciphertext, $key);
echo "Plaintext: " . $plaintext . "\n";
echo "Key: " . bin2hex($key) . "\n"; // Affiche la clé en hexadécimal pour une meilleure lisibilité
echo "Ciphertext: " . bin2hex($ciphertext) . "\n"; // Affiche le chiffré en hexadécimal
echo "Decrypted: " . $decrypted . "\n";
```

Qui devrait afficher quelque chose comme :

```txt
Plaintext: HELLO
Key: b10cb2753b
Ciphertext: f949fe3974
Decrypted: HELLO
Conseils
```

- Pour générer la clé, utilisez random_bytes(), qui produit des octets cryptographiquement sûrs. Évitez rand() et mt_rand() : leur suite est prévisible, ce qui ruine la sécurité du masque.
- Assurez-vous que la clé est de la même longueur que le message.
- Utilisez l'opérateur ^ en PHP pour effectuer l'opération XOR entre les caractères.
- Le chiffrement et le déchiffrement sont symétriques : la même opération est utilisée dans les deux fonctions.
- Testez vos fonctions avec différents messages pour vous assurer de leur bon fonctionnement.
