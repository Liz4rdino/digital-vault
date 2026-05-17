# 🛡️ Digital Vault/Cofre Digital - Secure Authentication and Asset Monitoring Laboratory

This project is a **Cyber ​​Defense Laboratory** focused on the practical study of authentication mechanisms, protection against brute-force attacks, compliance with the LGPD (Brazilian General Data Protection Law), and secure session management using **Native PHP** and **MySQL**.

The project arose from the need to evolve a previous academic application (focused on demonstrating SQL Injection vulnerabilities) into a robust environment, applying concepts from the **OWASP Top 10** and defenses in depth.

## 🚀 Implemented Features

- **Credential Protection:** Password hashing using the **Bcrypt** encryption algorithm (`password_hash` and `password_verify`), ensuring confidentiality even in the event of a database leak.
- **Brute Force Defense (Rate Limiting):** Monitoring of failed attempts by IP address at the database layer, applying automatic temporary blocking for 3 minutes after 3 consecutive failures.
- **SQL Injection Prevention (SQLi):** Strict use of *Prepared Statements* (`mysqli_prepare`) in all interactions with the database.
- **Role-Based Access Control (RBAC):** Strict restriction of administrative pages (`admin.php`), session integrity validation, and prevention of *Session Fixation* via ID regeneration.
- **Friendly Error Handling (Anti-Enumeration):** Generic error messages to prevent the active discovery of valid emails by attackers.
- **SIEM Audit Dashboard:** Visualization of intrusion attempts dynamically grouped by date (Folders/Accordion

## 🛠️ Technologies Used

- PHP 8.x (Native)
- MySQL / MariaDB
- Bootstrap 5 (Front-End Interface)

## 🤝 Credits and Development Process

This repository reflects a modern approach to software engineering and cybersecurity:

1. **Original Code Base:** The interface logic, login route structuring, and original database design were developed by me, based on previous laboratory projects in academic partnership.
2. **Co-piloting with AI (Google Gemini):** I used the advanced Gemini model as a Code Review partner and security architecture consultant to:
- Validate the lifecycle of database objects and resolve synchronous command concurrency (*Commands out of sync*).
- Refine the logic for grouping audit logs by date and security modeling aligned with LGPD guidelines (data minimization and lifecycle).

**Note for Recruiters:** The use of Artificial Intelligence in this project simulated a real corporate *Pair Programming* environment, where AI acted as the security advisory arm and I acted as the software architect, local infrastructure engineer, tester, and validator of business rules.