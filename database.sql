CREATE DATABASE IF NOT EXISTS endemora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE endemora;

CREATE TABLE family (id INT AUTO_INCREMENT PRIMARY KEY, family_name VARCHAR(120) NOT NULL UNIQUE);
CREATE TABLE conservation_status (id INT AUTO_INCREMENT PRIMARY KEY, status_name VARCHAR(80) NOT NULL UNIQUE, status_code VARCHAR(5) NOT NULL UNIQUE);
CREATE TABLE region (id INT AUTO_INCREMENT PRIMARY KEY, region_name VARCHAR(120) NOT NULL UNIQUE);
CREATE TABLE species (
 id INT AUTO_INCREMENT PRIMARY KEY,
 scientific_name VARCHAR(180) NOT NULL UNIQUE,
 common_name VARCHAR(180) NOT NULL,
 description TEXT NULL,
 is_endemic ENUM('Yes','No','To verify') NOT NULL DEFAULT 'To verify',
 family_id INT NOT NULL,
 status_id INT NULL,
 image_url VARCHAR(500) NULL,
 image_photographer VARCHAR(180) NULL,
 image_license VARCHAR(120) NULL,
 image_source_url VARCHAR(500) NULL,
 source VARCHAR(500) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_species_family FOREIGN KEY (family_id) REFERENCES family(id),
 CONSTRAINT fk_species_status FOREIGN KEY (status_id) REFERENCES conservation_status(id) ON DELETE SET NULL
);
CREATE TABLE local_name (
 id INT AUTO_INCREMENT PRIMARY KEY,
 species_id INT NOT NULL,
 name VARCHAR(180) NOT NULL,
 language VARCHAR(100) NOT NULL,
 CONSTRAINT fk_local_species FOREIGN KEY (species_id) REFERENCES species(id) ON DELETE CASCADE
);
CREATE TABLE species_region (
 species_id INT NOT NULL,
 region_id INT NOT NULL,
 PRIMARY KEY (species_id, region_id),
 CONSTRAINT fk_sr_species FOREIGN KEY (species_id) REFERENCES species(id) ON DELETE CASCADE,
 CONSTRAINT fk_sr_region FOREIGN KEY (region_id) REFERENCES region(id) ON DELETE CASCADE
);
CREATE TABLE admin_users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(100) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO family (family_name) VALUES
('Bovidae'),('Tarsiidae'),('Suidae'),('Tragulidae'),('Cervidae'),('Pteropodidae'),('Cynocephalidae'),('Muridae'),('Manidae'),('Hystricidae'),('Mephitidae'),('Tupaiidae'),('Sciuridae'),('Erinaceidae');
INSERT INTO conservation_status (status_name,status_code) VALUES
('Critically Endangered','CR'),('Endangered','EN'),('Vulnerable','VU'),('Near Threatened','NT'),('Least Concern','LC'),('Not Evaluated','NE');
INSERT INTO region (region_name) VALUES ('Luzon'),('Visayas'),('Mindanao'),('Palawan'),('Mindoro'),('Calamian Islands'),('Balabac Island Group'),('Dinagat Islands'),('Samar'),('Leyte'),('Bohol'),('Panay'),('Negros'),('Cebu'),('Busuanga'),('Culion'),('Calauit'),('Bugsuk'),('Ramos Island');
INSERT INTO admin_users (username,password) VALUES ('admin','$2y$12$7ut4gmOS/8rfINUJTmLiIuqVUTSlvvzkc0nfXrYXyJJZMbsJ.vvq.');

-- Initial records transcribed from the ENDEMORA working draft. Verify taxonomy, endemicity,
-- conservation assessments and ranges before treating these records as final.
INSERT INTO species (common_name,scientific_name,family_id,status_id,is_endemic,description,source) VALUES
('Tamaraw','Bubalus mindorensis',1,1,'Yes',NULL,NULL),
('Philippine Tarsier','Carlito syrichta',2,4,'Yes',NULL,NULL),
('Visayan Warty Pig','Sus cebifrons',3,1,'Yes',NULL,NULL),
('Balabac Chevrotain','Tragulus nigricans',4,2,'Yes',NULL,NULL),
('Calamian Deer','Axis calamianensis',5,2,'Yes',NULL,NULL),
('Luzon Pygmy Fruit Bat','Otopteropus cartilagonodus',6,5,'Yes',NULL,NULL),
('Philippine Colugo','Cynocephalus volans',7,5,'Yes',NULL,NULL),
('Northern Luzon Giant Cloud Rat','Phloeomys pallidus',8,5,'Yes',NULL,NULL),
('Philippine Pangolin','Manis culionensis',9,1,'Yes',NULL,NULL),
('Philippine Spotted Deer','Rusa alfredi',5,2,'Yes',NULL,NULL),
('Golden-crowned Flying Fox','Acerodon jubatus',6,2,'Yes',NULL,NULL),
('Philippine Porcupine','Hystrix pumila',10,3,'Yes',NULL,NULL),
('Philippine Brown Deer','Rusa marianna',5,3,'Yes',NULL,NULL),
('Palawan Stink Badger','Mydaus marchei',11,5,'Yes',NULL,NULL),
('Mindanao Treeshrew','Tupaia everetti',12,5,'Yes',NULL,NULL),
('Philippine Naked-backed Fruit Bat','Dobsonia chapmani',6,1,'Yes',NULL,NULL),
("Fischer's Pygmy Fruit Bat",'Haplonycteris fischeri',6,5,'Yes',NULL,NULL),
('Palawan Montane Squirrel','Sundasciurus rabori',13,6,'To verify',NULL,NULL),
('Mindanao Moonrat','Podogymnura truei',14,5,'Yes',NULL,NULL),
('Dinagat Gymnure','Podogymnura aureospinula',14,2,'Yes',NULL,NULL);

-- Geographic ranges transcribed from the draft; use the admin editor to revise them after verification.
INSERT INTO species_region (species_id,region_id)
SELECT s.id,r.id FROM species s JOIN region r ON
 (s.scientific_name='Bubalus mindorensis' AND r.region_name='Mindoro') OR
 (s.scientific_name='Carlito syrichta' AND r.region_name IN ('Bohol','Samar','Leyte','Mindanao')) OR
 (s.scientific_name='Sus cebifrons' AND r.region_name IN ('Negros','Panay')) OR
 (s.scientific_name='Tragulus nigricans' AND r.region_name IN ('Balabac Island Group','Bugsuk','Ramos Island')) OR
 (s.scientific_name='Axis calamianensis' AND r.region_name IN ('Calamian Islands','Busuanga','Culion','Calauit')) OR
 (s.scientific_name='Otopteropus cartilagonodus' AND r.region_name='Luzon') OR
 (s.scientific_name='Cynocephalus volans' AND r.region_name='Mindanao') OR
 (s.scientific_name='Phloeomys pallidus' AND r.region_name='Luzon') OR
 (s.scientific_name='Manis culionensis' AND r.region_name='Palawan') OR
 (s.scientific_name='Rusa alfredi' AND r.region_name IN ('Negros','Panay')) OR
 (s.scientific_name='Acerodon jubatus' AND r.region_name IN ('Luzon','Visayas','Mindanao')) OR
 (s.scientific_name='Hystrix pumila' AND r.region_name IN ('Palawan','Busuanga')) OR
 (s.scientific_name='Rusa marianna' AND r.region_name IN ('Luzon','Mindanao')) OR
 (s.scientific_name='Mydaus marchei' AND r.region_name='Palawan') OR
 (s.scientific_name='Tupaia everetti' AND r.region_name='Mindanao') OR
 (s.scientific_name='Dobsonia chapmani' AND r.region_name IN ('Cebu','Negros')) OR
 (s.scientific_name='Haplonycteris fischeri' AND r.region_name IN ('Luzon','Visayas','Mindanao')) OR
 (s.scientific_name='Sundasciurus rabori' AND r.region_name='Palawan') OR
 (s.scientific_name='Podogymnura truei' AND r.region_name='Mindanao') OR
 (s.scientific_name='Podogymnura aureospinula' AND r.region_name='Dinagat Islands');
