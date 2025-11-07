# Setup

1- créer la base de données et lancer le script dans le répértoire db

2- modifier la configuration dans le fichier config/database.php

3- lancer avec le port qui vous convient. Ex:
```bash
php -S localhost:8080
```

# Test
1- Tester avec un logiciel API Client comme Postman ou insomnia


<!-- pour faire marcher sudo , dans web1 et web2 -->
echo "www-data ALL=(ALL) NOPASSWD: /usr/bin/docker" > /etc/sudoers.d/www-data
chmod 440 /etc/sudoers.d/www-data


