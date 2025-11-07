-- On copie ces lignes dans un fichier "Dockerfile"

# Fichier : Dockerfile
FROM mysql:8.0

# Ajouter une configuration personnalisée dans l'image
<!-- COPY my.cnf /etc/mysql/conf.d/my.cnf -->

# Définir le mot de passe root par défaut
# ENV MYSQL_ROOT_PASSWORD=rootpass
# Étape 3 : On autorise le compte root sans mot de passe
ENV MYSQL_ALLOW_EMPTY_PASSWORD=yes

EXPOSE 3306


-- On cree l'image a partir de la commande suivante :
    sudo docker build -t custom-mysql .

-- on cree 2 ou 3 fichiers : my.cnf et my2.cnf qui contiennet :
    Un my.cnf :
        [mysqld]
        log-bin=mysql-bin
        binlog_format=ROW
        server-id=1           # temporaire pour l'image de base
        binlog_do_db=cluster_db
        auto_increment_increment=2

    Un my1.cnf :
        [mysqld]
        server-id=1
        log-bin=mysql-bin
        binlog_do_db=cluster_db
        auto_increment_increment=2
        auto_increment_offset=1

    Un my2.cnf :
        [mysqld]
        server-id=2
        log-bin=mysql-bin
        binlog_do_db=cluster_db
        auto_increment_increment=2
        auto_increment_offset=2



-- Creation de 2 container mysql-master1 et mysql-master2 :
    # === Master 1 ===
        sudo docker run -d --name mysql-master1 \
        -e MYSQL_ALLOW_EMPTY_PASSWORD=yes \
        -v $(pwd)/master1-data:/var/lib/mysql \
        -v $(pwd)/my1.cnf:/etc/mysql/conf.d/my.cnf \
        -p 3307:3306 custom-mysql


    # === Master 2 ===
        sudo docker run -d --name mysql-master2 \
        -e MYSQL_ALLOW_EMPTY_PASSWORD=yes \
        -v $(pwd)/master2-data:/var/lib/mysql \
        -v $(pwd)/my2.cnf:/etc/mysql/conf.d/my.cnf \
        -p 3308:3306 custom-mysql

-- Teste de connexion :
sudo docker exec -it mysql-master1 mysql -uroot
sudo docker exec -it mysql-master2 mysql -uroot

-- Creation d'un utilisateur de replication sur chaque serveur 
    CREATE DATABASE cluster_db;
    CREATE USER 'semi'@'%' IDENTIFIED WITH mysql_native_password BY '';
    GRANT REPLICATION SLAVE ON *.* TO 'semi'@'%';
    FLUSH PRIVILEGES;
    FLUSH TABLES WITH READ LOCK;


-- Verification de configuration binlog par: SHOW MASTER STATUS;
    Pour le Master 1 (exemple):
    +------------------+----------+--------------+------------------+-------------------+
    | File             | Position | Binlog_Do_DB | Binlog_Ignore_DB | Executed_Gtid_Set |
    +------------------+----------+--------------+------------------+-------------------+
    | mysql-bin.000003 |      859 | cluster_db   |                  |                   |
    +------------------+----------+--------------+------------------+-------------------+

    Pour le Master 2 (exemple):
    +------------------+----------+--------------+------------------+-------------------+
    | File             | Position | Binlog_Do_DB | Binlog_Ignore_DB | Executed_Gtid_Set |
    +------------------+----------+--------------+------------------+-------------------+
    | mysql-bin.000003 |      860 | cluster_db   |                  |                   |
    +------------------+----------+--------------+------------------+-------------------+   

-- Recuperation des ip de chaque serveur
    sudo docker inspect -f '{{range.NetworkSettings.Networks}}{{.IPAddress}}{{end}}' mysql-master1
    sudo docker inspect -f '{{range.NetworkSettings.Networks}}{{.IPAddress}}{{end}}' mysql-master2


-- Configuration de replication croise :
    Dans le Master 1 :
        CHANGE REPLICATION SOURCE TO
            SOURCE_HOST='172.17.0.3',
            SOURCE_USER='semi',
            SOURCE_PASSWORD='',
            SOURCE_LOG_FILE='mysql-bin.000003',
            SOURCE_LOG_POS=989;

        START REPLICA;
        UNLOCK TABLES;

    Dans le Master 2:
        CHANGE REPLICATION SOURCE TO
            SOURCE_HOST='172.17.0.2',
            SOURCE_USER='semi',
            SOURCE_PASSWORD='',
            SOURCE_LOG_FILE='mysql-bin.000003',
            SOURCE_LOG_POS=989;

        START REPLICA;
        UNLOCK TABLES;

-- Derniere verification avec : SHOW REPLICA STATUS\G;
 => On doit trouver le resultat :
    Replica_IO_Running: Yes
    Replica_SQL_Running: Yes


### CONFIGURATION DE HAPROXY POUR REPARTIR LES TACHES ENTRE 2 DB
-- Copie l’exécutable HAProxy
    sudo cp /usr/sbin/haproxy /usr/local/bin/haproxy-mysql

-- Crée un fichier de config dédié
    sudo mkdir -p /etc/haproxy-mysql
    sudo nano /etc/haproxy-mysql/haproxy-mysql.cfg

    contenu :
        global
            log /dev/log local0
            maxconn 200
            pidfile /var/run/haproxy-mysql.pid
            user haproxy
            group haproxy
            daemon

        defaults
            log global
            mode tcp
            option tcplog
            timeout connect 10s
            timeout client 1m
            timeout server 1m

        frontend mysql_front
            bind *:3309
            default_backend mysql_back

        backend mysql_back
            mode tcp
            balance roundrobin
            option mysql-check user semi

            server master1 127.0.0.1:3307 check
            server master2 127.0.0.1:3308 check backup

--- Creer un service systemd dedie :
    sudo nano /etc/systemd/system/haproxy-mysql.service
    contenu :
        [Unit]
        Description=HAProxy MySQL Load Balancer
        After=network.target

        [Service]
        ExecStart=/usr/local/bin/haproxy-mysql -Ws -f /etc/haproxy-mysql/haproxy-mysql.cfg -p /var/run/haproxy-mysql.pid
        ExecReload=/bin/kill -USR2 $MAINPID
        KillMode=mixed
        Restart=always
        User=root
        Group=root

        [Install]
        WantedBy=multi-user.target

--- Active et demarre le service :
    sudo systemctl daemon-reload
    sudo systemctl enable haproxy-mysql
    sudo systemctl start haproxy-mysql
    sudo systemctl status haproxy-mysql

--- Teste :
    mysql -h 127.0.0.1 -P 3309 -u semi -e "SHOW DATABASES;"
    mysql -h 127.0.0.1 -P 3306 -u semi -e "SELECT @@hostname, @@port;"
    mysql -h 127.0.0.1 -P 3309 -u semi -e "INSERT INTO test(nom) VALUES ('via_haproxy2');"
    mysql -h 127.0.0.1 -P 3309 -u semi -e "SELECT * FROM test ORDER BY id;"

--- Arreter et Supprimer 
    sudo systemctl stop haproxy-mysql
    sudo systemctl disable haproxy-mysql
    sudo rm /etc/systemd/system/haproxy-mysql.service
    sudo systemctl daemon-reload    