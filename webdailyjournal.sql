-- Database untuk project My Daily Journal
CREATE DATABASE IF NOT EXISTS webdailyjournal;
USE webdailyjournal;

CREATE TABLE IF NOT EXISTS user (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password TEXT NOT NULL,
  foto TEXT NOT NULL,
  PRIMARY KEY (id)
);

-- user awal: admin / 123456 (password disimpan dalam bentuk md5)
INSERT INTO user (username, password, foto)
SELECT 'admin', MD5('123456'), ''
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM user WHERE username = 'admin');
