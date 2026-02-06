# Event Management Laravel Project

## Requirements

- PHP  8.5.2 
- Composer  
- MySQL  
- XAMPP 

## Setup Instructions

### 1. Clone the repository

git link - https://github.com/Akesha1234/laravel-event-management.git


### 2. Install dependencies

composer install

### 3. Create environment file

cp .env.example .env


### 4. Generate application key

php artisan key:generate


### 5. Database Configuration

Open .env file and update:

DB_DATABASE=event_management 
DB_USERNAME=root  
DB_PASSWORD=


### 6. Run Migrations

php artisan migrate


### 7. Seed Database

php artisan db:seed


### 8. Start Application

php artisan serve


## Features Implemented
 
- CRUD for events  
- Form validation  
- Database migrations  
- Clean folder structure  

## Screenshots

### Events List
![Events List](screenshots/EventList.png)

### Create Event
![Create](screenshots/create.png)
![Create Message Successfully](screenshots/CreateMessageSuccessfully.png)

### Event Details
![Details](screenshots/details.png)

### Edit Event
![Edit](screenshots/edit.png)
![Update Message Successfully](screenshots/UpdateMessageSuccessfully.png)


### Delete Event
![Delete](screenshots/delete.png)
![Delete Message Successfully](screenshots/DeleteMessageSuccessfully.png)


### Database
![Database](screenshots/database.png)
