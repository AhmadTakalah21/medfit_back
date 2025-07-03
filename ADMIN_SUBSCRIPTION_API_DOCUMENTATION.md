# Admin Subscription Management API Documentation

This document describes the API endpoints available for administrators to manage subscriber assignments to coaches and dietitians.

## Authentication

All endpoints require authentication using Laravel Sanctum. Include the bearer token in the Authorization header:

```
Authorization: Bearer {your-token}
```

## Base URL

```
/api/v1/admin/subscriptions
```

## Endpoints

### 1. Get All Subscriptions

Retrieve all subscriptions with pagination.

**Endpoint:** `GET /api/v1/admin/subscriptions`

**Query Parameters:**
- `per_page` (optional): Number of items per page (default: 15)

**Response:**
```json
{
    "status": true,
    "message": "Subscriptions retrieved successfully",
    "data": {
        "data": [
            {
                "id": 1,
                "user": {
                    "id": 1,
                    "name": "John Doe",
                    "email": "john@example.com",
                    "phone": "+1234567890",
                    "gender": "male",
                    "birthday": "1990-01-01T00:00:00.000000Z",
                    "is_active": true,
                    "status": "active",
                    "information": {
                        "age": 30,
                        "weight": 75,
                        "length": 170,
                        "chronic_diseases": "None",
                        "waist_circumference": 80.5,
                        "chest": 95.0,
                        "shoulder": 45.0,
                        "thigh_circumference": 55.0,
                        "forearm_circumference": 30.0,
                        "created_at": "2024-01-01T00:00:00.000000Z"
                    }
                },
                "coach": {
                    "id": 2,
                    "name": "Coach Smith",
                    "email": "coach@example.com",
                    "phone": "+1234567891"
                },
                "dietitian": {
                    "id": 3,
                    "name": "Dietitian Johnson",
                    "email": "dietitian@example.com",
                    "phone": "+1234567892"
                },
                "status": 1,
                "created_at": "2024-01-01T00:00:00.000000Z"
            }
        ],
        "current_page": 1,
        "per_page": 15,
        "total": 1
    }
}
```

### 2. Assign Subscriber

Assign a subscriber to coach and/or dietitian. If a subscription already exists for the user, it will be updated.

**Endpoint:** `POST /api/v1/admin/subscriptions/assign`

**Request Body:**
```json
{
    "user_id": 1,
    "coach_id": 2,
    "dietitian_id": 3,
    "status": 1
}
```

**Validation Rules:**
- `user_id`: required, integer, exists in users table
- `coach_id`: nullable, integer, exists in users table
- `dietitian_id`: nullable, integer, exists in users table
- `status`: nullable, integer, in:0,1 (0 = inactive, 1 = active)

**Notes:**
- At least one of `coach_id` or `dietitian_id` must be provided
- If a subscription already exists for the user, it will be updated
- If no subscription exists, a new one will be created

**Response:**
```json
{
    "status": true,
    "message": "Subscriber assigned successfully",
    "data": {
        "id": 1,
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+1234567890",
            "gender": "male",
            "birthday": "1990-01-01T00:00:00.000000Z",
            "is_active": true,
            "status": "active",
            "information": {
                "age": 30,
                "weight": 75,
                "length": 170,
                "chronic_diseases": "None",
                "waist_circumference": 80.5,
                "chest": 95.0,
                "shoulder": 45.0,
                "thigh_circumference": 55.0,
                "forearm_circumference": 30.0,
                "created_at": "2024-01-01T00:00:00.000000Z"
            }
        },
        "coach": {
            "id": 2,
            "name": "Coach Smith",
            "email": "coach@example.com",
            "phone": "+1234567891"
        },
        "dietitian": {
            "id": 3,
            "name": "Dietitian Johnson",
            "email": "dietitian@example.com",
            "phone": "+1234567892"
        },
        "status": 1,
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 3. Get Subscription Details

Retrieve detailed information about a specific subscription.

**Endpoint:** `GET /api/v1/admin/subscriptions/{id}`

**Parameters:**
- `id` (required): The ID of the subscription

**Response:**
```json
{
    "status": true,
    "message": "Subscription details retrieved successfully",
    "data": {
        "id": 1,
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+1234567890",
            "gender": "male",
            "birthday": "1990-01-01T00:00:00.000000Z",
            "is_active": true,
            "status": "active",
            "information": {
                "age": 30,
                "weight": 75,
                "length": 170,
                "chronic_diseases": "None",
                "waist_circumference": 80.5,
                "chest": 95.0,
                "shoulder": 45.0,
                "thigh_circumference": 55.0,
                "forearm_circumference": 30.0,
                "created_at": "2024-01-01T00:00:00.000000Z"
            }
        },
        "coach": {
            "id": 2,
            "name": "Coach Smith",
            "email": "coach@example.com",
            "phone": "+1234567891"
        },
        "dietitian": {
            "id": 3,
            "name": "Dietitian Johnson",
            "email": "dietitian@example.com",
            "phone": "+1234567892"
        },
        "status": 1,
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 4. Update Subscription

Update an existing subscription.

**Endpoint:** `PUT /api/v1/admin/subscriptions/{id}`

**Parameters:**
- `id` (required): The ID of the subscription

**Request Body:**
```json
{
    "user_id": 1,
    "coach_id": 2,
    "dietitian_id": 3,
    "status": 1
}
```

**Response:**
```json
{
    "status": true,
    "message": "Subscription updated successfully",
    "data": {
        "id": 1,
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+1234567890",
            "gender": "male",
            "birthday": "1990-01-01T00:00:00.000000Z",
            "is_active": true,
            "status": "active",
            "information": {
                "age": 30,
                "weight": 75,
                "length": 170,
                "chronic_diseases": "None",
                "waist_circumference": 80.5,
                "chest": 95.0,
                "shoulder": 45.0,
                "thigh_circumference": 55.0,
                "forearm_circumference": 30.0,
                "created_at": "2024-01-01T00:00:00.000000Z"
            }
        },
        "coach": {
            "id": 2,
            "name": "Coach Smith",
            "email": "coach@example.com",
            "phone": "+1234567891"
        },
        "dietitian": {
            "id": 3,
            "name": "Dietitian Johnson",
            "email": "dietitian@example.com",
            "phone": "+1234567892"
        },
        "status": 1,
        "created_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 5. Delete Subscription

Delete a subscription.

**Endpoint:** `DELETE /api/v1/admin/subscriptions/{id}`

**Parameters:**
- `id` (required): The ID of the subscription

**Response:**
```json
{
    "status": true,
    "message": "Subscription deleted successfully"
}
```

### 6. Get Available Coaches

Get list of available coaches for assignment.

**Endpoint:** `GET /api/v1/admin/subscriptions/coaches/list`

**Response:**
```json
{
    "status": true,
    "message": "Coaches retrieved successfully",
    "data": [
        {
            "id": 2,
            "name": "Coach Smith",
            "email": "coach@example.com",
            "phone": "+1234567891"
        },
        {
            "id": 4,
            "name": "Coach Brown",
            "email": "coach2@example.com",
            "phone": "+1234567893"
        }
    ]
}
```

### 7. Get Available Dietitians

Get list of available dietitians for assignment.

**Endpoint:** `GET /api/v1/admin/subscriptions/dietitians/list`

**Response:**
```json
{
    "status": true,
    "message": "Dietitians retrieved successfully",
    "data": [
        {
            "id": 3,
            "name": "Dietitian Johnson",
            "email": "dietitian@example.com",
            "phone": "+1234567892"
        },
        {
            "id": 5,
            "name": "Dietitian Wilson",
            "email": "dietitian2@example.com",
            "phone": "+1234567894"
        }
    ]
}
```

### 8. Get Available Users

Get list of available users (subscribers) for assignment.

**Endpoint:** `GET /api/v1/admin/subscriptions/users/list`

**Response:**
```json
{
    "status": true,
    "message": "Users retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+1234567890"
        },
        {
            "id": 6,
            "name": "Jane Smith",
            "email": "jane@example.com",
            "phone": "+1234567895"
        }
    ]
}
```

## Assignment Scenarios

### Scenario 1: Assign to Coach Only
```json
{
    "user_id": 1,
    "coach_id": 2,
    "status": 1
}
```

### Scenario 2: Assign to Dietitian Only
```json
{
    "user_id": 1,
    "dietitian_id": 3,
    "status": 1
}
```

### Scenario 3: Assign to Both Coach and Dietitian
```json
{
    "user_id": 1,
    "coach_id": 2,
    "dietitian_id": 3,
    "status": 1
}
```

### Scenario 4: Update Existing Assignment
If a subscription already exists for the user, the assignment endpoint will update it instead of creating a new one.

## Error Responses

### 401 Unauthorized
```json
{
    "status": false,
    "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
    "status": false,
    "message": "You are not authorized to access this resource."
}
```

### 404 Not Found
```json
{
    "status": false,
    "message": "User not found."
}
```

### 422 Validation Error
```json
{
    "status": false,
    "message": "The given data was invalid.",
    "errors": {
        "user_id": ["User ID is required."],
        "assignment": ["At least one coach or dietitian must be assigned."]
    }
}
```

## Security

- All endpoints require authentication with a valid Sanctum token
- Users must have the `admin` role to access these endpoints
- Input validation is performed on all requests
- Role validation ensures only users with appropriate roles can be assigned

## Rate Limiting

These endpoints are subject to the same rate limiting as other API endpoints in the application.

## Testing

Run the tests for admin subscription functionality:

```bash
php artisan test tests/Feature/AdminSubscriptionManagementTest.php
```

## Database Seeding

To seed the database with sample data for testing:

```bash
php artisan db:seed --class=SubscriptionSeeder
```

This will create sample subscriptions with users, coaches, and dietitians for testing purposes. 