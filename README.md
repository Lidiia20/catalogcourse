\# CATALOG COURSE API



Backend API untuk Sistem Katalog Kursus Online







\# DESKRIPSI



Catalog Course API merupakan layanan backend berbasis REST API yang dikembangkan untuk mendukung sistem katalog kursus online. Aplikasi ini menyediakan fitur autentikasi pengguna, pengelolaan data kursus, serta pengaturan hak akses berbasis peran (role-based access control).



Sistem ini memungkinkan pengguna umum untuk mengakses katalog kursus tanpa login, sementara administrator memiliki akses penuh untuk mengelola data melalui operasi CRUD (Create, Read, Update, Delete).







\# FITUR UTAMA



\* Authentication (Register, Login, Logout) menggunakan Laravel Sanctum

\* Role-based Access Control (Admin dan User)

\* Public Course Catalog (dapat diakses tanpa login)

\* Manajemen Topics (CRUD - Admin only)

\* Manajemen Languages (CRUD - Admin only)

\* Manajemen Courses (CRUD - Admin only)

\* Fitur filter dan pencarian kursus

\* Pagination pada data kursus







\# TEKNOLOGI YANG DIGUNAKAN



\* Framework : Laravel 11

\* Bahasa Pemrograman : PHP 8.2+

\* Database : MySQL

\* Authentication : Laravel Sanctum







\# INSTALASI DAN KONFIGURASI



1\. Clone Repository



git clone https://github.com/USERNAME/catalogcourse.git

cd catalogcourse



2\. Install Dependencies



composer install



3\. Setup Environment



Salin file .env.example menjadi .env



Windows CMD:

copy .env.example .env



PowerShell / Linux / Mac:

cp .env.example .env



4\. Generate Application Key



php artisan key:generate



5\. Konfigurasi Database



Edit file .env sesuai konfigurasi database:



DB\_CONNECTION=mysql

DB\_HOST=127.0.0.1

DB\_PORT=3306

DB\_DATABASE=catalogcourse

DB\_USERNAME=root

DB\_PASSWORD=



6\. Buat Database



CREATE DATABASE catalogcourse;



7\. Jalankan Migration dan Seeder



php artisan migrate:fresh --seed



Perintah ini akan membuat:



\* Struktur tabel database

\* 2 user (Admin dan User)

\* 2 languages

\* 6 topics

\* 5 data kursus



8\. Jalankan Server



php artisan serve



Aplikasi dapat diakses melalui:

http://localhost:8000







\# AKUN DEFAULT



Admin

Email : \[admin@catalog.com](mailto:admin@catalog.com)

Password : admin123



User

Email : \[user@example.com](user@example.com)

Password : password123







\## DOKUMENTASI API



Base URL

http://localhost:8000/api







\## AUTHENTICATION



Register

POST /api/register



Login

POST /api/login



Logout

POST /api/logout

Header: Authorization Bearer {token}



Get Current User

GET /api/me

Header: Authorization Bearer {token}







\## TOPICS



Get All Topics (Public)

GET /api/topics



Create Topic (Admin)

POST /api/topics



Contoh Request:

{

"name": "Backend Development",

"description": "Backend programming courses",

"parent\_id": 1

}







\## LANGUAGES



Get All Languages (Public)

GET /api/languages



Create Language (Admin)

POST /api/languages



Contoh Request:

{

"name": "Japanese"

}







\## COURSES



Get All Courses (Public)

GET /api/courses



Filter Courses:

/api/courses?topic\_id=2

/api/courses?language\_id=1

/api/courses?level=BEGINNER

/api/courses?search=Laravel



Create Course (Admin)

POST /api/courses



Contoh Request:

{

"topic\_id": 2,

"language\_id": 1,

"title": "Advanced PHP Programming",

"description": "Pelajari PHP tingkat lanjut",

"short\_description": "Kuasai PHP Advanced",

"price": 850000,

"discount\_rate": 10,

"thumbnail\_url": "https://via.placeholder.com/300x200",

"level": "ADVANCE"

}



Level yang tersedia:

ALL LEVEL, BEGINNER, INTERMEDIATE, ADVANCE







\## HAK AKSES



GET /courses        → Public, User, Admin

POST /courses       → Admin

PUT /courses/{id}   → Admin

DELETE /courses/{id} → Admin



---



\## STRUKTUR DATABASE



Users



\* id, name, email, role, password, timestamps



Languages



\* id, name, timestamps



Topics



\* id, name, description, parent\_id, timestamps



Courses



\* id, topic\_id, language\_id, created\_by\_id, title, description, short\_description, price, discount\_rate, thumbnail\_url, level, timestamps



---



\## TUJUAN PENGEMBANGAN



Proyek ini dikembangkan untuk mengimplementasikan konsep backend REST API menggunakan Laravel dengan standar pengembangan modern, meliputi autentikasi berbasis token, pengelolaan data, serta pengaturan hak akses pengguna.



---



\## AUTHOR



Lidia Permata Rahma



Backend Developer (Laravel)



GitHub: https://github.com/yourusername



---



\## LICENSE



Project ini menggunakan lisensi MIT.



---



\## SUPPORT



Jika terdapat pertanyaan atau masukan, silakan membuat issue pada repository ini.



