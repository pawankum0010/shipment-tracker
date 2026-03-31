


## Shipment Tracker Assessment

**Candidate:** Pawan Kumar  
**Repository:** `https://github.com/pawankum0010/shipment-tracker`


### Setup

1. `composer install`
2. `cp .env.example .env`
3. Update database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_app_assesment
DB_USERNAME=root
DB_PASSWORD=new_password
```

4. `php artisan key:generate`
5. `php artisan migrate`
6. `php artisan db:seed`
7. `php artisan serve`
8. Open `http://127.0.0.1:8000/shipments`
9. `php artisan test`

### Routes

- `GET /shipments` list shipments with search and pagination
- `GET /shipments/{id}` shipment details with status timeline


Step By Step Screenshot
1. Home Page
http://127.0.0.1:8000/shipments
![alt text](image.png)

2. Paging Wise Data
http://127.0.0.1:8000/shipments?page=7
![alt text](image-1.png)

3. Search
http://127.0.0.1:8000/shipments?q=TRK-862684
![alt text](image-2.png)

4. Shipment details
http://127.0.0.1:8000/shipments/445
![alt text](image-3.png)
