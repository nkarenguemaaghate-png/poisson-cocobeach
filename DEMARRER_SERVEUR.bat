@echo off
chcp 65001 >nul
title Poisson Cocobeach - Lancement du Serveur Web

echo ========================================================
echo       POISSON COCOBEACH - DEMARRAGE DU SERVEUR WEB
echo ========================================================
echo.

set PHP_BIN=php

where php >nul 2>nul
if %errorlevel% neq 0 (
    if exist "C:\xampp\php\php.exe" (
        set PHP_BIN="C:\xampp\php\php.exe"
    ) else if exist "C:\xamppp\php\php.exe" (
        set PHP_BIN="C:\xamppp\php\php.exe"
    ) else (
        echo [ERREUR] PHP n'a pas ete trouve dans le PATH ni dans C:\xampp\php.
        echo Veuillez installer XAMPP ou ajouter PHP a votre variable d'environnement PATH.
        echo.
        pause
        exit /b 1
    )
)

echo [+] PHP detecte : %PHP_BIN%

if not exist ".env" (
    if exist ".env.example" (
        echo [*] Creation du fichier .env depuis .env.example...
        copy .env.example .env >nul
        %PHP_BIN% artisan key:generate
    )
)

echo [*] Nettoyage et optimisation du cache...
%PHP_BIN% artisan optimize:clear >nul 2>&1

echo.
echo ========================================================
echo [OK] Serveur en cours d'execution !
echo.
echo  - Boutique & Accueil : http://127.0.0.1:8000
echo  - Peche du Jour      : http://127.0.0.1:8000/la-peche-du-jour
echo  - Espace Gerance     : http://127.0.0.1:8000/admin/login
echo.
echo  Identifiants Gerance :
echo    Email    : nkarenguemaaghate@gmail.com
echo    Pass     : 2023 Nguema
echo ========================================================
echo.
echo (Pour arreter le serveur, fermez simplement cette fenetre)
echo.

%PHP_BIN% artisan serve --host=127.0.0.1 --port=8000

pause

