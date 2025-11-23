#Simple PHP Task Manager REST API
- This project is a minimal REST-like API built with pure PHP 8+, It is following an object-oriented structure and storing data in a JSON file.
- It implements basic task management: create, list, retrieve, and delete tasks.
- REST API built using only standard PHP or Pure PHP server-side programming without any frameworks. 
- It provides basic CRUD operations for managing tasks and uses a JSON file (tasks.json).

#The API supports:
- Creating tasks (JSON body or URL quick-add)
- Retrieving all tasks
- Retrieving a task by ID
- Deleting a task (via GET route using `action=delete`)

#Project Structure
- Note: The root directory may vary depending on deployment.  
'public/index.php' is your API entry file.

#Requirements
- PHP 8.0
- Web server (Apache)
- Writable 'data/tasks.json' file.

#Installation
1- Clone or download the project.
2- Ensure 'tasks.json' exists:
- Put this inside:
'''json
[]

#Make sure PHP has write permissions
- chmod 777 data/tasks.json

#Navigate to Your Project Folder
- You can navigate your project by your command prompt (CMD) to the root directory of your project where the public/ folder is located.
- cd path\to\your\project

#Serve the /public directory:
- XAMPP → htdocs/project/public
- Linux Apache → /var/www/project/public

#Run the application
- Run the PHP built-in server from the project root:
- php -S localhost:8080 -t public
- Access the API in your Browser:
- http://localhost:8080/index.php

#Project structure
project/
│
├── public/
│   └── index.php              # Router & entry point
│
├── src/
│   ├── TaskController.php     # Handles requests and responses
│   └── TaskRepository.php     # File storage & CRUD logic
│
├── data/
│   └── tasks.json             # JSON persistence file
│
└── README.md


#API Routes\API Endpoints

1. Create Task (POST/index.php)

- Creates a new task using JSON input.

Request:
POST /  
Content-Type: application/json


Body example:
201 Created 

{
  "title": "Shopping,
  "description": "Milk , bread , coffee"
}


Response:

{
    "id": 6,
    "title": "Shopping",
    "description": " Milk , bread , coffee "
}

2. Get All Tasks(GET request)

http://localhost:8080/project/public/index.php

GET /index.php

Response:
200 OK

[
    {
        "id": 1,
        "title": "Shopping",
        "description": "Milk"
    },
    {
        "id": 2,
        "title": "Shopping",
        "description": "Milk"
    },
    {
        "id": 5,
        "title": "Shopping-New",
        "description": "Shoes"
    },
    {
        "id": 6,
        "title": "Shopping",
        "description": " Milk , bread , coffee "
    }
]

 4.Retrieve individual tasks by ID()
- GET /?id=1 
or
- project/public?id=1


Response:
200 OK

{
    "id": 1,
    "title": "Shopping",
    "description": "Milk"
}

#OR

-project/public?id=6

Response:
200 OK

{
    "id": 6,
    "title": "Shopping",
    "description": " Milk , bread , coffee "
}


If not found:
404 Not Found
{ 
 "error": "Task not found" 
}


5. Delete Task
project/public?id=7&action=delete

Response:
200 OK on success
{
    "message": "Task deleted successfully"
}

If the ID does not exist:
404 Not Found 

{
 "error": "Task not found"
}


#Data Storage Format (tasks.json)

Response
200 OK

[
    {
        "id": 1,
        "title": "Shopping",
        "description": "Milk"
    },
    {
        "id": 2,
        "title": "Shopping",
        "description": "Milk"
    },
    {
        "id": 6,
        "title": "Shopping",
        "description": " Milk , bread , coffee "
    }
]

#ID generation rule:
- new_id = (highest existing id) + 1

#Technical Implementation
- Pure PHP 8
- Object-oriented (two classes)
1- TaskRepository → Handles CRUD, file read/write
2- TaskController → Handles incoming requests, validates input, prepares JSON responses
- JSON Input / Output
- Meaningful HTTP status codes:
1- 200 OK
2- 201 Created
3- 400 Bad Request
4- 404 Not Found
- Minimal Router
Located in:
public/index.php


#Code Overview
- index.php
- Reads method
- Handles query parameters
- Routes to TaskController
- TaskController.php
- Handles validation
- Returns JSON responses
- Calls repository functions
- TaskRepository.php
- Reads/writes tasks.json
- Generates IDs
- CRUD operations

#Notes & Limitations
- No PUT / PATCH support (optional later)
- Deleting via GET is non-standard.

#No authentication
- For small-scale use only.
- Not recommended for production.
- This project is open-source and free to use.