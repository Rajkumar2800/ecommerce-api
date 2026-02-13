Routes:
    
    Register: 
        http://127.0.0.1:8000/api/auth/register

        {
            "name": "John Doe",
            "email": "john@example.com",
            "password": "password123",
            "password_confirmation": "password123"
        }

    login:
        http://127.0.0.1:8000/api/auth/login

        {
            "email": "john@example.com",
            "password": "password123"
        }

    logout: 
        http://127.0.0.1:8000/api/auth/logout
        