## commands to run the App

### Clone the App
- git clone https://github.com/haidyeed/I-stock.git

- cd M-order
- cp .env.example .env
- composer install
- php artisan key:generate

### Database setup & commands 
- CREATE DATABASE i_stock

- php artisan migrate
- php artisan db:seed

### .env setup for DB and Payment keys
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=i_stock
DB_USERNAME=root
DB_PASSWORD=

## logs viewer url 
(rap2hpoutre package)
http://127.0.0.1:8000/logs

## run on ..
http://127.0.0.1:8000

### Run tests
- php artisan test

## Authentication (using passport)
**any user password is 12345678    via seeder or you may register yourself.**

📁 Project Structure (only changed files or folders)
I-stock/
├── app
│    └── Http
│      └── Controllers    
|        └── Dashboard    #for api controllers
│      └── Middleware     #for token verification
│      └── Requests       #for validation
│    └── Listeners        #for dispatching event
│    └── Models 
│    └── Observers        #for stock and stock transfer
│    └── Providers 
│    └── Services         #for search and filter inventory items
├── database
│   └── factories
│   └── migrations
│   └── seeders
├── routes
│   └── api.php
├── storage
│   └── logs
├── tests
├── .env.example
└── README.md

# APIS Doc.
## Authentication

## Auth.
### Register
- METHOD: POST
- URL: http://127.0.0.1:8000/api/register
- BODY: {
            "email":"test@mail.com",
            "password":"12345678",
            "password_confirmation":"12345678",
            "name":"test name"
        }
- SUCCESS RESPONSE: {
                "success": "Account successfully registered.",
                "user": {
                    "name": "test name",
                    "email": "test@mail.com",
                    "updated_at": "2026-03-15T17:22:22.000000Z",
                    "created_at": "2026-03-15T17:22:22.000000Z",
                    "id": 1102
                }
            }
- ERROR RESPONSE: {
                        "errors": "Unprocessable Entity",
                        "message": {
                            "email": [
                                "The email has already been taken."
                            ]
                        }
                    }
## Login
- METHOD: POST
- URL: http://127.0.0.1:8000/api/login   
- BODY: {
            "name":"test@mail.com",
            "password":"12345678"
        }
- SUCCESS RESPONSE: {
                        "success": {
                            "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9......."
                        },
                        "user": {
                            "id": 1,
                            "name": "test name",
                            "email": "test@mail.com",
                            "email_verified_at": "2026-03-15T16:20:17.000000Z",
                            "created_at": "2026-03-15T05:19:04.000000Z",
                            "updated_at": "2026-03-15T05:19:04.000000Z"
                        }
                    }
- ERROR RESPONSE: {
                    "errors": "unauthorized",
                    "message": "These credentials do not match our records."
                  }
## List-view-delete
### list all items (paginated) (inventory item / warehouse / stock / stock transfer)
- URL:
inventory items list : http://127.0.0.1:8000/api/inventoryItems
warehoses list: http://127.0.0.1:8000/api/warehouses
stocks list: http://127.0.0.1:8000/api/stocks
stock transfers list: http://127.0.0.1:8000/api/stock-transfers
- METHOD: GET
- AUTHORIZATION: Bearer Token
- BODY: 
- RESPONSE: {
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1556,
                "name": "Officia",
                "sku": "SQ-2848",
                "price": "734509.74",
                "status": 1,
                "order": 82,
                "created_at": "2026-03-14T23:23:40.000000Z",
                "updated_at": "2026-03-14T23:23:40.000000Z"
            },
            {
                "id": 1555,
                "name": "Eveniet",
                "sku": "ZF-1278",
                "price": "867921.10",
                "status": 1,
                "order": 50,
                "created_at": "2026-03-14T23:23:40.000000Z",
                "updated_at": "2026-03-14T23:23:40.000000Z"
            },
            {
                "id": 1554,
                "name": "Earum",
                "sku": "TM-5494",
                "price": "1450734.95",
                "status": 1,
                "order": 66,
                "created_at": "2026-03-14T23:23:40.000000Z",
                "updated_at": "2026-03-14T23:23:40.000000Z"
            },
            ......
        ],
        "first_page_url": "http://127.0.0.1:8000/api/inventoryItems?inventoryitempage=1",
        "from": 1,
        "last_page": 3,
        "last_page_url": "http://127.0.0.1:8000/api/inventoryItems?inventoryitempage=3",
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/inventoryItems?inventoryitempage=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": "http://127.0.0.1:8000/api/inventoryItems?inventoryitempage=2",
                "label": "2",
                "page": 2,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/inventoryItems?inventoryitempage=3",
                "label": "3",
                "page": 3,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/inventoryItems?inventoryitempage=2",
                "label": "Next &raquo;",
                "page": 2,
                "active": false
            }
        ],
        "next_page_url": "http://127.0.0.1:8000/api/inventoryItems?inventoryitempage=2",
        "path": "http://127.0.0.1:8000/api/inventoryItems",
        "per_page": 10,
        "prev_page_url": null,
        "to": 10,
        "total": 29
    }
}

### view single item (inventory item / warehouse / stock / stock transfer)
- URL:
inventory item: http://127.0.0.1:8000/api/inventoryItems/2
warehose: http://127.0.0.1:8000/api/warehouses/6
stock: http://127.0.0.1:8000/api/stocks/1
stock transfer: http://127.0.0.1:8000/api/stock-transfers/7
- METHOD: GET
- AUTHORIZATION: Bearer Token
- BODY: 
- Response:
{
    "success": true,
    "data": {
        "id": 2,
        "name": "new Androidphone",
        "sku": "SP002",
        "price": "900.00",
        "status": 1,
        "order": 0,
        "created_at": "2026-03-13T17:48:20.000000Z",
        "updated_at": "2026-03-13T20:16:16.000000Z"
    }
}

### delete item (inventory item / warehouse / stock)
- URL: 
inventory item: http://127.0.0.1:8000/api/inventoryItems/600
warehose: http://127.0.0.1:8000/api/warehouses/6
stock: http://127.0.0.1:8000/api/stocks/1
- METHOD: DELETE
- AUTHORIZATION: Bearer Token
- BODY: 
- SUCCESS Response: {
    "success": true,
    "message": "inventory Item deleted successfully"
}
- ERROR RESPONSE: {
    "error": "inventory item deletion failed",
    "message": "No query results for model [App\\Models\\InventoryItem] 9"
}

## create  (inventory item / warehouse / stock / stock transfer)
### create inventory item
- METHOD: POST
- URL: http://127.0.0.1:8000/api/inventoryItems
- AUTHORIZATION: Bearer Token
- BODY: {
        "name": "Smartphone",
        "sku": "SP001",
        "price": 800,
        "order": 1,
        "status": 1
      }
- SUCCESS RESPONSE: {
                        "success": "Inventory Item successfully created.",
                        "Inventory Item": {
                            "name": "IOSphone",
                            "sku": "SP000001",
                            "price": 800,
                            "updated_at": "2026-03-15T01:28:10.000000Z",
                            "created_at": "2026-03-15T01:28:10.000000Z",
                            "id": 1557
                        }
                    }
- ERROR RESPONSE: {
                    "message": "The sku has already been taken.",
                    "errors": {
                        "sku": [
                            "The sku has already been taken."
                        ]
                    }
                  }

### create warehouse
- METHOD: POST
- URL: http://127.0.0.1:8000/api/warehouses
- AUTHORIZATION: Bearer Token
- BODY: {
        "name": "Smartphone",
        "location": "Cairo",
        "order": 1,
        "status": 1
        "order": 1,
        "status": 1
      }
- SUCCESS RESPONSE: {
                        "success": "Warehouse successfully created.",
                        "Warehouse": {
                            "location": "Giza",
                            "status": 1,
                            "order": 1,
                            "name": "Smartphone",
                            "updated_at": "2026-03-14T15:36:52.000000Z",
                            "created_at": "2026-03-14T15:36:52.000000Z",
                            "id": 4
                        }
                    }
- ERROR RESPONSE:   {
                        "message": "The combination of name and location must be unique.",
                        "errors": {
                            "name": [
                                "The combination of name and location must be unique."
                            ]
                        }
                    }

### create stock
- METHOD: POST
- URL: http://127.0.0.1:8000/api/stocks
- AUTHORIZATION: Bearer Token
- BODY: {
            "warehouse_id": 807,
            "inventory_item_id": 503,
            "quantity": 20,
            "user_id": 1,
            "status": 1
        }
- SUCCESS RESPONSE: {
                        "success": "Stock successfully created.",
                        "Stock": {
                            "quantity": 20,
                            "warehouse_id": 807,
                            "inventory_item_id": 503,
                            "user_id": 1,
                            "updated_at": "2026-03-15T00:05:23.000000Z",
                            "created_at": "2026-03-15T00:05:23.000000Z",
                            "id": 415
                        }
                    }
- ERROR RESPONSE:   {
                        "message": "The combination of warehouse and inventory item must be unique.",
                        "errors": {
                            "inventory_item_id": [
                                "The combination of warehouse and inventory item must be unique."
                            ]
                        }
                    }

### create stock transfer
- METHOD: POST
- URL: http://127.0.0.1:8000/api/stock-transfers
- AUTHORIZATION: Bearer Token
- BODY: {
            "from_warehouse_id": 807,
            "to_warehouse_id": 805,
            "inventory_item_id": 502,
            "quantity": 2,
            "user_id": 1,
            "type": "stock_transferred"
        }
- SUCCESS RESPONSE: {
                        "success": "Stock Transfer successfully created.",
                        "Stock Transfer": {
                            "quantity": 2,
                            "from_warehouse_id": 807,
                            "to_warehouse_id": 805,
                            "inventory_item_id": 502,
                            "type": "stock_transferred",
                            "user_id": 1,
                            "updated_at": "2026-03-15T01:38:57.000000Z",
                            "created_at": "2026-03-15T01:38:57.000000Z",
                            "id": 320
                        }
                    }
- ERROR RESPONSE:   {
                        "message": "The selected from warehouse id is invalid.",
                        "errors": {
                            "from_warehouse_id": [
                                "The selected from warehouse id is invalid."
                            ]
                        }
                    }

## update (inventory item / warehouse)
### update inventory item
- METHOD: PUT
- URL: http://127.0.0.1:8000/api/inventoryItems/2
- AUTHORIZATION: Bearer Token
- BODY: {
            "name": "new Androidphone"
        }
- SUCCESS RESPONSE: {
                        "success": "Inventory Item successfully updated.",
                        "Inventory Item": {
                            "id": 2,
                            "name": "new Androidphone",
                            "sku": "SP002",
                            "price": "900.00",
                            "status": 1,
                            "order": 0,
                            "created_at": "2026-03-13T17:48:20.000000Z",
                            "updated_at": "2026-03-13T20:16:16.000000Z"
                        }
                    }
- ERROR RESPONSE:   {
                        "error": "Failed to update Inventory Item.",
                        "message": "The sku has already been taken."
                    }

### update warehouse
- METHOD: PUT
- URL: http://127.0.0.1:8000/api/warehouses/2
- AUTHORIZATION: Bearer Token
- BODY: {
            "order": 10,
        }
- SUCCESS RESPONSE: {
                        "success": "Warehouse successfully updated.",
                        "Warehouse": {
                            "id": 508,
                            "name": "Ut v",
                            "location": "El.",
                            "status": 1,
                            "order": 10,
                            "created_at": "2026-03-14T23:04:17.000000Z",
                            "updated_at": "2026-03-15T01:49:45.000000Z"
                        }
                    }
- ERROR RESPONSE:   {
                        "error": "Failed to update Warehouse.",
                        "message": "The name has already been taken."
                    }


## search inventory item 
- METHOD: GET
- URL: http://127.0.0.1:8000/api/inventoryItem/search?name=phone&max_price=1000&min_price=800
- AUTHORIZATION: Bearer Token
- BODY:
- SUCCESS RESPONSE: {
                        "message": "Inventory Items found",
                        "data": [
                            {
                                "id": 1557,
                                "name": "IOSphone",
                                "sku": "SP000001",
                                "price": "800.00",
                                "status": 1,
                                "order": 0,
                                "created_at": "2026-03-15T01:28:10.000000Z",
                                "updated_at": "2026-03-15T01:28:10.000000Z"
                            },
                            {
                                "id": 1,
                                "name": "Smartphone",
                                "sku": "SP001",
                                "price": "800.00",
                                "status": 1,
                                "order": 1,
                                "created_at": "2026-03-13T17:47:35.000000Z",
                                "updated_at": "2026-03-13T17:47:35.000000Z"
                            }
                        ]
                    }


### notes
- stocks are only updated via stock transfers trigger (that changes quantity), but can be created via stock transfers or api end point
- stock transfer observer is used to increase or decrease the stock quantity according to stock transfer type
- stock observer is used to flush the cache and make a stock transfers on creating or deleting a stock
- stock boot validates that quantity can't be negative and fire an event on quantity less than 50 
- TODO::status column is added in each model in order to rely on whether the item is on/off for retreival
- TODO:: a daily scheduled task for reporting if there is any conflicts between stock transfers calculations and stocks quantity, by comparing quantity of each inventory_item_id in warehouse_id coming from stock transfers calculation (sum quantity according to type) and the quantity value of this  inventory_item_id in warehouse_id coming from the stocks table, and if any change is found report it in a reports table listing user_id, warehouse_id , inventory_item_id, calculated_quantity, stock quantity at specific time (reported_at), this background daily task will helped in tracking any changes and handling any uncertain situation that may happen.
