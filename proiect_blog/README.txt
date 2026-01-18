Copiați folderul proiect_blog în C:/xampp/htdocs/.

Accesați localhost/phpmyadmin și creați baza de date blog_db.

Importați fișierul blog_db.sql furnizat în arhivă.

Accesați în browser localhost/proiect_blog/index.


Cont Admin: username: andrei  parola: 1234

de creat .htaccess cu codu
ErrorDocument 404 /proiect_blog/404.php
RewriteEngine On

# 1. Elimină extensia .php din URL
# Dacă utilizatorul scrie /login, serverul caută /login.php
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME}.php -f
RewriteRule ^([^\.]+)$ $1.php [NC,L]
