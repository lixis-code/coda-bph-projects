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
