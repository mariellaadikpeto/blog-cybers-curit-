<?php
require_once 'vendor/autoload.php';
session_start();

$client = new Google_Client();
$client->setClientId('TON_CLIENT_ID');
$client->setClientSecret('TON_CLIENT_SECRET');
$client->setRedirectUri('http://localhost/connexion_google.php');

$client->addScope("email");
$client->addScope("profile");

if (!isset($_GET['code'])) {
    header('Location: ' . $client->createAuthUrl());
    exit;
} else {

    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token['access_token']);

    $google_service = new Google_Service_Oauth2($client);
    $google_user = $google_service->userinfo->get();

    // Ici tu récupères :
    $email = $google_user->email;
    $prenom = $google_user->givenName;
    $nom = $google_user->familyName;

    // ➜ enregistrer ou connecter l'utilisateur
}
