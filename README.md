# Aapai

[Live home services demo](https://aapai.infinityfree.me/)

A PHP and MySQL application for browsing local services, booking workers and managing service requests.

## Local setup

1. Use PHP 8 with mysqli and a new MySQL or MariaDB database.
2. Import catalog.sql into the empty database. It includes sample services and categories only.
3. Copy php/config.example.php to php/config.php and set the database credentials locally.
4. Run php -S 127.0.0.1:8000 in the repository directory and visit http://127.0.0.1:8000/.

Use sample information only. This portfolio version excludes personal records, worker documents, real payment details and account credentials. ID uploads are disabled. Review authentication, data handling and payment flows before any production use.
