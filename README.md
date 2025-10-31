
## About This Projct

This project is a Laravel API project, a blog project
with clean architecture
CURD blog and category
Clean policy and resource
And validation
, regular user restriction with admin
, cache and blog search bar
, a welcome message to the email of users who register that is sent in the log
, has future and unit tests
And...

## Prerequisites

PHP 8
Mysql 5
Laravel 12

## Quick start-up

1 = git clone https://github.com/Abolfzl80/...
2 = composer install
3 = php artisan migrate
4 = php artisan serve

## Tests

php artisan test

## Structure

    App/
        Http/
            Controllers/
            Requests/
            Resources/
        Jobs/
        Mail/
        Models/
        Policies/
        Repositories/
        Services/
    Database/
        Migrations/
    Resources/
        Views/    
    Routes/
    Tests/
        Feature/
        Unit/

## Routes

POST = http/127.0.0.1:8000/api/regester
POST = http/127.0.0.1:8000/api/login

GET = http/127.0.0.1:8000/api/category
POST = http/127.0.0.1:8000/api/category
DELETE = http/127.0.0.1:8000/api/category/{id}

GET = http/127.0.0.1:8000/api/blogs 
POST = http/127.0.0.1:8000/api/blogs
GET = http/127.0.0.1:8000/api/blogs/{id}
PUT|PATCH = http/127.0.0.1:8000/api/blogs/{id}
DELETE = http/127.0.0.1:8000/api/blogs/{id}

## License

MIT License © 2025 - Github: @abolyoo
