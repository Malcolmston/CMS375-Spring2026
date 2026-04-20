# Med Health application

### Team members:
* Malcolm
* Dylan
* Alex

### How to run the project:

**Option 1 (php composer):**
1. Clone the repository: `git clone https://github.com/Malcolm-D/Med-Health-Application.git`
2. Run `composer install` to install dependencies
3. Create a `.env` file in the project root with your database credentials (see the basic `.env` example below)
4. Import the SQL files into your database in this order:
    1. `sql/database.sql`
    2. `sql/table.sql`
    3. `sql/trigger.sql`
    4. `sql/function.sql`
    5. `sql/view.sql`
    6. `sql/procedure.sql`
    7. `sql/event.sql`
5. Apply the seed data files from `sql/data/`:
    - `allergy.sql`, `institution.sql`, `interactions.sql`, `medicine.sql`, `vaccine.sql`, `visit.sql`
6. (Optional) Generate a self-signed certificate for HTTPS:
```bash
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout /etc/apache2/ssl/server.key \
    -out /etc/apache2/ssl/server.crt \
    -subj "/C=US/ST=State/L=City/O=Organization/OU=Department/CN=localhost" \
    -addext "basicConstraints=CA:FALSE" \
    -addext "subjectAltName=DNS:localhost,IP:127.0.0.1"
```

**Option 2 (php with docker):**
1. Clone the repository: `git clone https://github.com/Malcolm-D/Med-Health-Application.git`
2. Run `docker-compose up -d` or `docker compose up -d` to start the development server
3. Open `http://localhost:8080` or `https://localhost:8443` in your browser
4. Run `docker exec -it spring2026-web php /var/www/html/basic.php` to run the testing users php file
> Note: if in docker run
> `docker exec -it <container_name> sh -c "mysql -u user -pPASSWORD db < /path/to/file.sql"`

**Option 3 (php with xampp):**
1. Clone the repository: `git clone https://github.com/Malcolm-D/Med-Health-Application.git`
2. Place the project folder inside your XAMPP `htdocs` directory
3. Start Apache and MySQL from the XAMPP control panel
4. Create a database in phpMyAdmin (or via CLI) and create a `.env` file in the project root with your credentials (see the basic `.env` example below)
5. Run `composer install` in the project root to install dependencies
6. Import the SQL files into your database in this order:
    1. `sql/database.sql`
    2. `sql/table.sql`
    3. `sql/trigger.sql`
    4. `sql/function.sql`
    5. `sql/view.sql`
    6. `sql/procedure.sql`
    7. `sql/event.sql`
7. Apply the seed data files from `sql/data/`:
    - `allergy.sql`, `institution.sql`, `interactions.sql`, `medicine.sql`, `vaccine.sql`, `visit.sql`
8. Open `http://localhost/Med-Health-Application/` in your browser

> users using ** docker compose ** with gain accsess to the mailpit server at `http://localhost:8025`

#### basic .env

> Go to 'https://newsapi.org/docs' to get an API key for the news api

```dotenv
NEWS_API_KEY=<api_key>
DB_HOST=mysql
DB_PORT=3306
DB_USER=app
DB_PASS=app
DB_NAME=med_helth
MAIL_HOST=mailpit
MAIL_PORT=1025
```

### routing diagram:

```mermaid
journey
    title Med Health User Journey
    section Discovery
        Visit home page: 5: Patient, Staff, Admin, Institution
        Browse services and about pages: 4: Patient
        Read blog and FAQ: 3: Patient
    section Onboarding
        Register new account: 3: Patient
        Log in: 4: Patient, Staff, Admin, Institution
        Reset forgotten password: 2: Patient, Staff
    section Patient Care
        View patient dashboard: 5: Patient
        Check upcoming appointments: 5: Patient
        Review prescriptions: 5: Patient
        View lab results: 4: Patient
        Browse visit history: 4: Patient
        Find nearby clinics on map: 4: Patient
        Manage schedule: 4: Patient
    section Staff Workflow
        View staff dashboard: 5: Staff
        Access role-specific dashboard: 5: Staff
        Search for a patient: 4: Staff
        Search medicine catalog: 4: Staff
        Check drug interactions: 4: Staff
        Look up diagnoses: 4: Staff
        Find nearest institutions: 3: Staff
    section Administration
        Manage users via admin dashboard: 5: Admin
        Manage institution settings: 5: Institution
    section Sign Out
        Log out: 5: Patient, Staff, Admin, Institution
```

------


** What is the project about (background & motivation)? Why did you choose this idea? **

> The aim of this project is to create a unified system that connects patients to care. 
> Amidst a world where medications are prohibitively expensive and medical care becomes less and less
> accessible, there needs to be a system to help the average consumer.


** Who are the target users? **

> Patients, Doctors EMTs, and others in the medical field, such as psychologists.

** What is the context? **

> The medical field currently uses a couple of different systems for managing patient information.
> This creates significant gaps in how patients can receive care. The goal of this project is to create a website that reduces much of the stress that comes with visiting your medical professionals.

> Create a project that can not just bring patients closer to the field of medicine, but also bring some
> transparency to what your care will look like


** What are the websites will be able to serve and how? **
** Include a rough sketch of your idea (if available). **

![notation](allergy.png)

> How will the tasks be distributed among teammates?

> we will all take 5 tables and make the php associated with them

`
Malcom - user, log, backup_log, drug_schedule, vaccines
Dylan - doctor_visit, visit, institution, allergy, user_allergy
Alex - perscription, perscription_item, parent, medicine, medicine_interaction
`
