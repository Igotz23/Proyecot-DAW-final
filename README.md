## FLEE❗ ScapeRoom

En nuestra empresa vamos a crear un “Escape Room” para adolescentes. En esta sala de escape, los adolescentes aprenderán que las personas que conocen por internet no son de fiar. Esta escape room se podrá usar en una página web, y la web se adaptará a la pantalla del usuario, es decir, será responsive.

### 🏢Estructura
* **Frontend**:
    * Vue.js ⚡
    * TailwindCSS 🌿
* **Backend**:
    * Laravel (PHP) 🐘
    * MySQL 🗄️
* **Contenedores**:
    * Docker 🐋
    * MySQL 🗄️
        
### 🧑‍💻Colaboradores

* Ander Merino
* Ander Pinheiro
* Igotz Villameriel
* Izaro Gaminde

### ⚙️ Instalación con Docker

1. Clona el repositorio
```
git clone  https://github.com/Igotz23/Proyecot-DAW-final
```
2. Levanta la aplicación
```
Ve a la carpeta del proyecto
sudo cp .env.example .env
```
```
Cambia la IP del host en vite.config.js
sudo nano vite.config.js
```
```
sudo docker compose up -d --build
```
```
sudo docker exec -it t5_2dw3d_escaperoom-php-1 bash
```
```
composer install
php artisan migrate
php artisan db:seed
```
3. Accede a la aplicación

    Dirección: [10.2.54.200:8080](10.2.54.200:8080/])



### ⚙️ Clona el repositorio
1. Biltegia Klonatu
```
git clone https://github.com/Igotz23/Proyecot-DAW-final
```
2. Levanta la aplicación  
En el primer terminal
```
npm run dev
```
En el segundo terminal
```
php artisan serve
```
En el tercer terminal
```
npm install sweetalert2
npm install @fortawesome/fontawesome-free
npm install canvas-confetti
php artisan migrate
php artisan db:seed
composer require laravel/sanctum

```
3. Accede a la aplicación

    Dirección: [127.0.0.1:8080](127.0.0.1:8000/])
