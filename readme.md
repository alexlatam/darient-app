# Darient App

Fullstack project for Software Engineer position application.

## Project Structure

- **backend**: Laravel (Dockerized with Sail, Onion Architecture, Sanctum Auth)
- **frontend**: React (TypeScript)

---

## Backend (Laravel)

### Features

- Dockerized with Laravel Sail
- Authentication via Laravel Sanctum (token-based)
- Onion Architecture: Domain, Application, Infrastructure layers in `src/` for Tasks module
- Tests with PHPUnit

### Getting Started

Clone the repository
```bash
   git clone https://github.com/alexlatam/darient-app.git
```

Up backend app [Backend]
1. Move for backend project
```bash
  cd darient-app/backend
```
   
2. Copy environment file
```bash
   cp .env.example .env
```

3. Start containers with Sail
```bash
./vendor/bin/sail up -d
```

4.Install dependencies
```bash
./vendor/bin/sail composer install
```

5.Generate application key
```bash
./vendor/bin/sail artisan key:generate
```
6.Run migrations and seeds
```bash
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed
```

7.Running Tests
```bash
./vendor/bin/sail test
# OR
./vendor/bin/sail artisan test
./vendor/bin/sail artisan test --testsuite Unit
```


## Documentation
There is a APIRest postman collection. That you can import on postman to interact with endpoints. 
Also there are example responses.
```bash
  backend/Darient.postman_collection.json
```


