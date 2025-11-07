#!/bin/bash
echo "⏳ Waiting for MySQL masters..."
sleep 3

# Master 1 → Master 2
docker exec mysql-master1 mysql -uroot -e "
CHANGE REPLICATION SOURCE TO
    SOURCE_HOST='172.28.0.3',
    SOURCE_USER='semi',
    SOURCE_PASSWORD='',
    SOURCE_LOG_FILE='mysql-bin.000003',
    SOURCE_LOG_POS=197;
START REPLICA;
"

# Master 2 → Master 1
docker exec mysql-master2 mysql -uroot -e "
CHANGE REPLICATION SOURCE TO
    SOURCE_HOST='172.28.0.2',
    SOURCE_USER='semi',
    SOURCE_PASSWORD='',
    SOURCE_LOG_FILE='mysql-bin.000003',
    SOURCE_LOG_POS=197;
START REPLICA;
"

echo "✅ Master-Master replication setup completed!"
