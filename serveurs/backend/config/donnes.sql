CREATE TABLE IF NOT EXISTS my_base (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,             -- nom logique (ex: "BD1")
  container_id VARCHAR(128) NOT NULL,     -- ID du conteneur Docker (ex: 10a923aafd8e)
  container_name VARCHAR(128) NOT NULL,   -- nom du conteneur Docker (ex: mysql-master1)
  host VARCHAR(100) DEFAULT 'host.docker.internal', -- hôte d’accès
  port INT DEFAULT 3306,                  -- port exposé ou du service
  role ENUM('master','slave') DEFAULT 'master',     -- rôle du nœud
  status ENUM('running','stopped') DEFAULT 'stopped', -- état actuel
  notes TEXT,                             -- remarques diverses
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO my_base 
(name, container_id, container_name, host, port, role, status, notes)
VALUES
('BD1', 'b5024132c288', 'mysql-master1', '172.28.0.2', 3307, 'master', 'running', 'Instance principale MySQL Master 1'),
('BD2', '16300d438dce', 'mysql-master2', '172.28.0.3', 3308, 'master', 'running', 'Instance secondaire MySQL Master 2');


CREATE TABLE IF NOT EXISTS my_web (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,             -- nom logique (ex: "Web1")
  container_id VARCHAR(128) NOT NULL,     -- ID du conteneur Docker
  container_name VARCHAR(128) NOT NULL,   -- nom du conteneur Docker
  host VARCHAR(100) DEFAULT 'host.docker.internal', -- hôte d’accès
  port INT DEFAULT 80,                     -- port exposé ou du service
  status ENUM('running','stopped') DEFAULT 'stopped', -- état actuel
  notes TEXT,                             -- remarques diverses
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO my_web 
(name, container_id, container_name, host, port, status, notes)
VALUES
('Web1', '477517005c8f', 'web1', '172.18.0.3', 80, 'running', 'Conteneur Web 1'),
('Web2', '655be5a7f9a6', 'web2', '172.18.0.2', 80, 'running', 'Conteneur Web 2');
