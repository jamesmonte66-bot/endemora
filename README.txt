ENDEMORA - Philippine Endemic Mammal Database

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8.0+ recommended
- MySQL / MariaDB

INSTALLATION
1. Extract the endemora_system folder into C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Import database.sql. It creates the database named endemora.
5. If your MySQL username/password differs from XAMPP defaults, edit config/database.php.
6. Open http://localhost/endemora_system/

ADMIN LOGIN
Username: admin
Password: Admin@12345
Change this password before putting the website online. The starter version uses a seeded admin account; add a password-change feature before production deployment.

FEATURES
- Public home page and species directory
- Search by common name, scientific name, and local name
- Filters by geographic region, endemicity, and conservation status
- Species detail pages with family, local names, regions, image credit, image license, image source and species source
- Admin login and species add/edit/delete
- Six required data tables from the PIT guide: species, family, conservation_status, local_name, region, species_region
- An additional admin_users table for authentication

IMPORTANT DATA NOTE
The 20 starter species and their initial statuses/ranges were transcribed from the supplied ENDEMORA working draft. They are not independently verified. Descriptions, local names, image URLs, photographer credits, licenses, image-source URLs, and species-source URLs are intentionally left blank rather than fabricated. Complete and verify these before final submission. The starter database uses a separate admin_users table in addition to the six PIT data tables.

IMAGE RULE
Only use images you own or images with a permitted Creative Commons license. Record the photographer, exact license, and source URL. Do not hotlink or publish uncredited images.
