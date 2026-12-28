# Data Navigator

Hello Everyone, This is a **Data Navigator** project.

The main purpose of this project is to demonstrate how **pagination** can be implemented in PHP with data retrieved from a MySQL database. AJAX is used to load pagination results dynamically without requiring a full-page refresh.

The project also demonstrates **sorting, searching, and filtering** of database records with pagination.

---

## 🛠️ Technologies Used

| Technology                   | Purpose                                      |
| ---------------------------- | -------------------------------------------- |
| **HTML5**                    | Structure of the web pages                   |
| **CSS3**                     | Styling and layout                           |
| **Vanilla JavaScript**       | Client-side functionality                    |
| **AJAX**                     | Asynchronous data loading                    |
| **PHP 8.0+**                 | Server-side programming and pagination logic |
| **SQL**                      | Database queries                             |
| **MySQL**                    | Database management                          |
| **XAMPP**                    | Local development environment                |
| **Git**                      | Version control                              |
| **Custom PHP MVC Framework** | Application architecture                     |
| **Composer**                 | Third-Party Packages                         |
---

## 📚 Learning Resource

I built this project while studying how to create a pagination script in PHP from the YouTube channel **Programming with Vishal**.

### Tutorial Used for Reference

**How to Create Pagination in PHP – Programming with Vishal**

🔗 https://youtu.be/t0gBYc7QEU8?si=2dyHmRpu8lAu4JME

> **Note:** This project was created for learning and practice purposes.

---

## 🗄️ Sample Database

To demonstrate the functionality, this project uses the sample **Employees Database** from the following GitHub repository:

**datacharmer/test_db – Employees Database**

🔗 https://github.com/datacharmer/test_db

The database contains sample employee-related data and tables such as:

* `employees`
* `departments`
* `dept_emp`
* `dept_manager`
* `salaries`
* `titles`
* `current_dept_emp`
* `current_dept_manager`

---

## 💻 Requirements

Before running the project, make sure you have the following installed:

* Windows OS *(instructions below are based on Windows)*
* XAMPP (Preferably 8.6.1)
* PHP 8.0 or higher
* Make sure the required PHP extensions are enabled in `php.ini`, including:
    * `curl`
    * `intl`
    * `zip`
    * `mbstring`

* MySQL
* A web browser
* Git *(optional, if you clone the project using Git)*
* Composer
* Active Internet Connection — Preferably a broadband connection


> **Important:** The project must be executed through a web server such as XAMPP. Do not open the PHP files directly from the file system.

---

## Packages

The following packages are used in custom mvc php framework during development:

* guzzlehttp/psr7
* league/route
* httpsoft/http-emitter

---


# 🚀 Installation & Setup

Follow the steps below to run the Data Navigator application successfully on your local machine.

## 1. Clone the Repository

Clone the project from GitHub and place the project inside the XAMPP `htdocs` directory.

For example:

```text
C:\xampp\htdocs\Data_Navigator
```

Then open the project using your preferred code editor, such as Visual Studio Code.

---

## 2. Configure XAMPP Apache httpd-vhosts.conf file

Open the below file in text editor or vs code to add **datanavigator.com** as the virtual host.

```text
C:\xampp\apache\conf\extra\httpd-vhosts.conf
```

Add the below code at bottom of the file. Edit it according to the location of your cloned project folder.

```text
<VirtualHost *:80>
    ServerName datanavigator.com
    DocumentRoot "C:/xampp/htdocs/Data_Navigator/public/"
    SetEnv APPLICATION_ENV "development"
    <Directory "C:/xampp/htdocs/Data_Navigator/public/">
        DirectoryIndex index.php
        AllowOverride All
        Order allow,deny
        Allow from all
    </Directory>
</VirtualHost>
```

Change it according to the directory where your project is located.
Because when the project folder is accessed via browser. Then all requests are forwarded to **public/index.php** file.

This configuration ensures that requests are correctly routed through the application's front controller.

Make sure the below line is uncommented (remove # in front of it) 

```text
Include conf/extra/httpd-vhosts.conf
```

in


```text
C:\xampp\apache\conf\httpd.conf
```

---

## 3. Edit hosts file

Open the file with administrative privileges located at below location:-


```text
C:\Windows\System32\drivers\etc\hosts
```

At the bottom of the file, add the following:- 

```text
127.0.0.1      localhost datanavigator.com 
```

And save the file.

---

## 4. Install All Required Dependencies

Run the following command in terminal or git:

```bash
composer install
```

---


## 5. Install XAMPP

Download and install XAMPP if it is not already installed on your system.

After installation, open the **XAMPP Control Panel**.

---

## 6. Start Apache and MySQL

Start the following services from the XAMPP Control Panel:

* **Apache**
* **MySQL**

Both services should be running before accessing the project.

---

## 7. Create the `employees` Database

Open your browser and navigate to:

```text
http://localhost/phpmyadmin
```

Create a new database named:

```text
employees
```

---

## 8. Download the Sample Database

Go to the following GitHub repository:

```text
https://github.com/datacharmer/test_db
```

Click the green **Code** button and select:

```text
Download ZIP
```

Extract the downloaded ZIP file.

After extraction, you should have a folder similar to:

```text
test_db-master
```

The folder contains the SQL file required to import the Employees Database.

---

## 9. Import the Employees Database

Open **Windows Command Prompt**:

1. Press `Win + R`
2. Type:

```text
cmd
```

3. Press **Enter**
4. Navigate to the extracted `test_db-master` folder.

Then run:

```bash
C:\xampp\mysql\bin\mysql -u root < employees.sql
```

If your XAMPP installation is located somewhere else, update the path to the MySQL executable accordingly.

The import process may take a few minutes because the database contains a significant amount of data.

If the command finishes without displaying any errors, the database import should be successful.

---

## 10. Verify the Database

Go back to:

```text
http://localhost/phpmyadmin
```

Select the `employees` database.

You should now see tables similar to:

```text
current_dept_emp
current_dept_manager
departments
dept_emp
dept_manager
employees
salaries
titles
```

If these tables are present, the sample Employees Database has been imported successfully.

---

# 📂 Project Setup

Copy or clone this project into the XAMPP web root directory:

```text
C:\xampp\htdocs\
```

For example:

```text
C:\xampp\htdocs\Data_Navigator\
```

If you are using Git, you can clone the repository directly into the `htdocs` directory.

Make sure the PHP files and project folders are located inside the XAMPP web root.

---

# ▶️ Running the Project

Make sure that both **Apache** and **MySQL** are running in XAMPP.

Then open your browser and navigate to:

```text
http://localhost/Data_Navigator/
```

Replace `Data_Navigator` with the actual name of your project folder if it is different.

The project should now load and display the employee data with pagination functionality.

---


# 📁 Project Architecture

A typical structure includes:

```text
Data_Navigator/
│
|-- app/
|      |-- Config/
|      |         |-- Routes.php
|      |-- Controllers/
|      |              |-- DefaultDataController.php
|      |              |-- HomeController.php
|      |-- Database/
|      |      |-- DatabaseConnection.php
|      |-- Filters/
|      |-- Helpers/
|      |      |-- testInput.php
|      |-- Libraries/
|      |-- Models/
|      |      |-- DefaultQuery.php
|      |      |-- Pagination.php
|      |      |-- SearchActive.php
|      |-- Views/
|      |      |-- index.html
|      |-- Language/
|-- public/
|      |-- css/
|      |      |-- style.css
|      |-- images/
|      |      |-- search_btn.png
|      |      |-- search.png
|      |-- js/
|      |      |-- closeFilter.js
|      |      |-- getData.js
|      |      |-- resetData.js
|      |      |-- script.js
|      |      |-- searchData.js
|      |      |-- showSearchDiv.js
|      |-- .htaccess
|      |-- index.php
|-- src/
|-- vendor/
|-- writable/
|-- composer.json
|-- composer.lock
|-- .gitignore
|-- readme.md
|-- LICENSE
```

The exact directory structure may vary depending on the current version of the repository.

---


# ⚙️ How It Works

The project demonstrates pagination using the following general flow:

```text
Browser
   │
   ▼
HTML / CSS / JavaScript
   │
   ▼
AJAX Request
   │
   ▼
PHP Pagination Script
   │
   ▼
MySQL Database
   │
   ▼
Employee Records
   │
   ▼
AJAX Response
   │
   ▼
Updated Data on Web Page
```

Instead of loading all records at once, the application retrieves a limited number of records for each page.

When the user selects another page, an AJAX request is sent to the PHP backend. The PHP script retrieves the corresponding records from MySQL and returns the results to the browser.

This allows the page content to be updated dynamically without requiring a complete page refresh.

---

# 🔑 Database Configuration

Make sure the database connection settings in the PHP project match your local MySQL configuration.

A typical XAMPP setup may use:

```text
Host: localhost
Username: root
Password:
Database: employees
```

If you have configured a MySQL password or changed the default MySQL settings, update the project's database connection accordingly.

---

# ✨ Features

The project demonstrates the following functionality:

* 📄 PHP pagination
* 🔄 AJAX-based dynamic pagination
* 🔍 Searching database records
* ↕️ Sorting database records
* 🎯 Filtering database records
* 🗄️ MySQL database integration
* ⚡ Dynamic data loading without full-page refresh
* 🌐 PHP and MySQL integration
* 📊 Working with large datasets
* 🖥️ Running PHP applications using XAMPP
* 🔧 Git version control
* 🐘 Custom PHP MVC Framework

---

# ⚠️ Important Notes

* Apache must be running before accessing the PHP project.
* MySQL must be running because the project retrieves data from the MySQL database.
* The project should be accessed through `localhost`, not by opening PHP files directly.
* The database name should be `employees` unless you modify the project's database configuration.
* The MySQL import command may take a few minutes because the sample database contains a significant amount of data.
* Make sure the path to XAMPP's MySQL executable is correct when importing the database.
* The instructions above assume that XAMPP is installed at:

```text
C:\xampp\
```

---

# 🔄 Alternative Server Environments

Although this project is demonstrated using XAMPP, you can use other local development environments or web servers as well.

However, the project requires:

* **PHP 8.0+**
* A web server capable of running PHP
* A MySQL database server

The database server must be **MySQL-compatible** with the project's database configuration.

---

# 🎯 Project Purpose

This project was created primarily for learning and practicing:

* PHP pagination
* Sorting data
* Searching data
* Filtering data
* MySQL database queries
* AJAX requests
* JavaScript DOM manipulation
* PHP and MySQL integration
* Working with large datasets
* Running PHP projects using XAMPP
* Using Git for version control

---

# 🙏 Credits & References

## Pagination Tutorial

**Programming with Vishal**

[How to Create Pagination in PHP](https://youtu.be/t0gBYc7QEU8?si=2dyHmRpu8lAu4JME)

## Sample Database

**datacharmer/test_db – Employees Database**

https://github.com/datacharmer/test_db

The Employees Database is used as sample data to demonstrate various functionalities of this project.

---

# 📄 License

This project is intended primarily for **educational and learning purposes**.

Please refer to the original [`datacharmer/test_db`](https://github.com/datacharmer/test_db) repository for the licensing terms and attribution requirements of the sample Employees Database.

---

## ⭐ If You Find This Project Helpful

If this project helped you understand **PHP pagination, AJAX, MySQL, searching, sorting, or filtering**, consider giving the repository a ⭐ on GitHub!
