# Система проката автомобилей — анализ предметной области и проектирование БД

## 1. Анализ предметной области

Акторы:
- **Гость** — просматривает каталог автомобилей (список, карточка).
- **Менеджер** — оформляет клиентов и аренды, ведёт договоры, меняет статусы.
- **Администратор** — всё, что менеджер, плюс удаление авто/клиентов, отмена аренд,
  управление справочником услуг. Создаётся сидером; регистрация даёт роль manager
  (учебное допущение).

Сущности и атрибуты:

| Сущность | Атрибуты | Назначение |
|---|---|---|
| users | name, email, password, role (admin/manager) | сотрудники системы |
| cars | brand, model, year, color, price_per_day, status (available/rented/maintenance), image | парк автомобилей |
| clients | full_name, passport (unique), phone, license_number (unique) | справочник клиентов |
| services | name, price | доп. услуги: кресло, GPS, страховка |
| rentals | car_id, client_id, user_id, start_date, end_date, total_cost, status (reserved/active/completed/cancelled) | факт аренды |
| rental_service | rental_id, service_id, price | состав услуг аренды + снапшот цены |
| contracts | rental_id (unique), terms, signature_path, signed_at | договор по аренде |

Бизнес-правила:
1. У одного автомобиля не может быть двух аренд с пересекающимися датами
   в статусах reserved/active. Границы включительно: выезд и возврат в один день — конфликт.
2. Стоимость = дни аренды (включительно, diffInDays + 1) × cars.price_per_day
   + сумма цен выбранных услуг. Фиксируется в rentals.total_cost на момент оформления
   (снапшот: последующее изменение цен не переоценивает историю).
3. Аренда + договор + услуги создаются одной DB::transaction — либо всё, либо ничего.
4. Статусы: reserved → active переводит авто в rented; active → completed и
   reserved/active → cancelled возвращают авто в available. Синхронизацию делает сервисный слой.
5. Договор создаётся вместе с арендой (terms — текст с условиями); загрузка скана
   подписи проставляет signed_at.
6. История аренды: car.show и client.show показывают все аренды сущности;
   dashboard — агрегаты по коллекциям (groupBy/map/sum/filter/sortBy).
7. Авто и клиента с арендами удалить нельзя (restrict); при удалении менеджера
   аренды сохраняются с user_id = NULL (set null).

## 2. ER-диаграмма (mermaid)

```mermaid
erDiagram
    USERS |o--o{ RENTALS : "оформляет"
    CARS ||--o{ RENTALS : "сдаётся в"
    CLIENTS ||--o{ RENTALS : "арендует"
    RENTALS ||--o| CONTRACTS : "имеет"
    RENTALS ||--o{ RENTAL_SERVICE : "включает"
    SERVICES ||--o{ RENTAL_SERVICE : "тарифицируется в"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin|manager"
    }
    CARS {
        bigint id PK
        string brand
        string model
        int year
        string color
        decimal price_per_day
        string status "available|rented|maintenance"
        string image "nullable"
    }
    CLIENTS {
        bigint id PK
        string full_name
        string passport UK
        string phone
        string license_number UK
    }
    SERVICES {
        bigint id PK
        string name
        decimal price
    }
    RENTALS {
        bigint id PK
        bigint car_id FK
        bigint client_id FK
        bigint user_id FK "nullable"
        date start_date
        date end_date
        decimal total_cost
        string status "reserved|active|completed|cancelled"
    }
    RENTAL_SERVICE {
        bigint rental_id PK,FK
        bigint service_id PK,FK
        decimal price "снапшот цены"
    }
    CONTRACTS {
        bigint id PK
        bigint rental_id FK,UK
        text terms
        string signature_path "nullable"
        timestamp signed_at "nullable"
    }
```

Примечание: у всех таблиц есть created_at/updated_at (timestamps) — на диаграмме опущены.

## 3. Схема для dbdiagram.io (DBML)

```dbml
Table users {
  id integer [pk, increment]
  name varchar
  email varchar [unique]
  password varchar
  role varchar [default: 'manager', note: 'admin | manager']
}

Table cars {
  id integer [pk, increment]
  brand varchar
  model varchar
  year integer
  color varchar
  price_per_day decimal(10,2)
  status varchar [default: 'available', note: 'available | rented | maintenance']
  image varchar [null]
}

Table clients {
  id integer [pk, increment]
  full_name varchar
  passport varchar [unique]
  phone varchar
  license_number varchar [unique]
}

Table services {
  id integer [pk, increment]
  name varchar
  price decimal(10,2)
}

Table rentals {
  id integer [pk, increment]
  car_id integer [not null]
  client_id integer [not null]
  user_id integer [null]
  start_date date
  end_date date
  total_cost decimal(10,2)
  status varchar [default: 'reserved', note: 'reserved | active | completed | cancelled']
}

Table rental_service {
  rental_id integer [not null]
  service_id integer [not null]
  price decimal(10,2)
  indexes {
    (rental_id, service_id) [pk]
  }
}

Table contracts {
  id integer [pk, increment]
  rental_id integer [not null, unique]
  terms text
  signature_path varchar [null]
  signed_at timestamp [null]
}

Ref: rentals.car_id > cars.id [delete: restrict]
Ref: rentals.client_id > clients.id [delete: restrict]
Ref: rentals.user_id > users.id [delete: set null]
Ref: contracts.rental_id - rentals.id [delete: cascade]
Ref: rental_service.rental_id > rentals.id [delete: cascade]
Ref: rental_service.service_id > services.id [delete: restrict]
```

## 4. Политика внешних ключей

| FK | Политика | Почему |
|---|---|---|
| rentals.car_id → cars | restrict | нельзя удалить авто с историей аренд |
| rentals.client_id → clients | restrict | нельзя удалить клиента с историей |
| rentals.user_id → users | set null (nullable) | удаление менеджера не уничтожает историю |
| contracts.rental_id → rentals | cascade | договор — зависимый документ, без аренды не существует |
| rental_service.rental_id → rentals | cascade | строки состава услуг живут только внутри аренды |
| rental_service.service_id → services | restrict | услугу, использованную в арендах, не удаляем |
