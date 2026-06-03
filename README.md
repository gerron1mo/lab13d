# Laboratorium 13D

**Autor:** Oleksandr Perepelytsia  
**Grupa laboratoryjna:** 6.7  

---

## Użyte polecenia systemowe i Docker

1. Generowanie bezpiecznych plików sekretów na hoście:
```bash
mkdir secrets
Set-Content -NoNewline -Path "secrets\db_root_password.txt" -Value "student_pass"
Set-Content -NoNewline -Path "secrets\pma_password.txt" -Value "student_pass"
```
2. Uruchomienie zmodyfikowanego środowiska LEMP za pomocą Compose:
```bash
PS C:\Studying\6_sem\Chmura\lab12> docker compose up -d
time="2026-06-03T21:52:58+02:00" level=warning msg="C:\\Studying\\6_sem\\Chmura\\lab12\\docker-compose.yml: the attribute `version` is obsolete, it will be ignored, please remove it to avoid potential confusion"
[+] up 6/6
 ✔ Network lab12net        Created                                                                                  0.0s
 ✔ Volume lab12_mysql_data Created                                                                                  0.0s
 ✔ Container web2_lemp     Started                                                                                  0.4s
 ✔ Container web3_lemp     Started                                                                                  0.4s
 ✔ Container web_pma       Started                                                                                  0.5s
 ✔ Container web1_lemp     Started                                                                                  0.5s
```
3. Instalacja rozszerzenia mysqli wewnątrz działającego kontenera PHP
```bash
PS C:\Studying\6_sem\Chmura\lab12> docker exec -it web2_lemp sh -c "docker-php-ext-install mysqli && kill -USR2 1"
Configuring for:
PHP Api Version:         20230831
Zend Module Api No:      20230831
Zend Extension Api No:   420230831
checking for grep that handles long lines and -e... /usr/bin/grep
checking for egrep... /usr/bin/grep -E
checking for a sed that does not truncate output... /usr/bin/sed
checking for pkg-config... /usr/bin/pkg-config
checking pkg-config is at least version 0.9.0... yes
checking for cc... cc
```
Stack LEMP działa poprawnie i wyświetla domyślnie wymaganą stronę. Weryfikacja żądania HTTP do serwera Nginx
```bash
(Invoke-WebRequest http://localhost:8081).Content
```
Można zainicjować testową bazę danych
```bash
PS C:\Studying\6_sem\Chmura\lab12> docker exec -it web3_lemp mysql -u root -pstudent_pass -e "SHOW DATABASES;"
mysql: [Warning] Using a password on the command line interface can be insecure.
+--------------------+
| Database           |
+--------------------+
| information_schema |
| mysql              |
| performance_schema |
| sys                |
+--------------------+
```
Weryfikacja obecności zamontowanych sekretów w kontenerze
```bash
PS C:\Studying\6_sem\Chmura\lab12> docker exec -it web3_lemp cat /run/secrets/db_root_password
student_pass
```
