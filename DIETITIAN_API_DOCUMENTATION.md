# Dietitian API Documentation

This document describes the API endpoints available for users with the `dietitian` role to manage their assigned subscribers.

## Authentication

All endpoints require authentication using Laravel Sanctum. Include the bearer token in the Authorization header:

```
Authorization: Bearer {your-token}
```

## Base URL

```
/api/v1/dietitian
```

## Endpoints

### 1. Get All Subscribers

Retrieve all subscribers assigned to the authenticated dietitian.

**Endpoint:** `GET /api/v1/dietitian/subscribers`

**Query Parameters:**
- `per_page` (optional): Number of items per page (default: 15)

**Response:**
```json
{
    "status": true,
    "message": "Subscribers retrieved successfully",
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
                "status": 1,
                "created_at": "2024-01-01T00:00:00.000000Z",
                "updated_at": "2024-01-01T00:00:00.000000Z"
            }
        ],
        "current_page": 1,
        "per_page": 15,
        "total": 1
    }
}
```

### 2. Get Subscriber Details

Retrieve detailed information about a specific subscriber.

**Endpoint:** `GET /api/v1/dietitian/subscribers/{subscriptionId}`

**Parameters:**
- `subscriptionId` (required): The ID of the subscription

**Response:**
```json
{
    "status": true,
    "message": "Subscriber details retrieved successfully",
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
        "status": 1,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 3. Update Subscriber Information

Update subscriber's personal information and measurements.

**Endpoint:** `PUT /api/v1/dietitian/subscribers/{subscriptionId}`

**Parameters:**
- `subscriptionId` (required): The ID of the subscription

**Request Body:**
```json
{
    "name": "John Doe Updated",
    "phone": "+1234567890",
    "age": 31,
    "weight": 76,
    "length": 170,
    "chronic_diseases": "None",
    "waist_circumference": 81.0,
    "chest": 95.5,
    "shoulder": 45.5,
    "thigh_circumference": 55.5,
    "forearm_circumference": 30.5
}
```

**Validation Rules:**
- `name`: nullable, string, max:255
- `phone`: nullable, string, regex:/^\+?[0-9]{10,15}$/
- `age`: nullable, integer, min:1, max:120
- `weight`: nullable, integer, min:1, max:500
- `length`: nullable, integer, min:30, max:300
- `chronic_diseases`: nullable, string, max:1000
- `waist_circumference`: nullable, numeric, min:10, max:200
- `chest`: nullable, numeric, min:10, max:200
- `shoulder`: nullable, numeric, min:10, max:200
- `thigh_circumference`: nullable, numeric, min:10, max:200
- `forearm_circumference`: nullable, numeric, min:10, max:200

**Response:**
```json
{
    "status": true,
    "message": "Subscriber information updated successfully",
    "data": {
        "id": 1,
        "name": "John Doe Updated",
        "email": "john@example.com",
        "phone": "+1234567890",
        "information": {
            "age": 31,
            "weight": 76,
            "length": 170,
            "chronic_diseases": "None",
            "waist_circumference": 81.0,
            "chest": 95.5,
            "shoulder": 45.5,
            "thigh_circumference": 55.5,
            "forearm_circumference": 30.5,
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    }
}
```

### 4. Get Subscriber History

Retrieve the complete history of a subscriber including all information records and level changes.

**Endpoint:** `GET /api/v1/dietitian/subscribers/{subscriptionId}/history`

**Parameters:**
- `subscriptionId` (required): The ID of the subscription

**Response:**
```json
{
    "status": true,
    "message": "Subscriber history retrieved successfully",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "phone": "+1234567890",
        "gender": "male",
        "birthday": "1990-01-01T00:00:00.000000Z",
        "is_active": true,
        "status": "active",
        "current_level": {
            "id": 1,
            "name": "Beginner",
            "time": "3 months"
        },
        "informations_history": [
            {
                "id": 1,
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
        ],
        "levels_history": [
            {
                "id": 1,
                "name": "Beginner",
                "time": "3 months",
                "pivot": {
                    "created_at": "2024-01-01T00:00:00.000000Z",
                    "updated_at": "2024-01-01T00:00:00.000000Z"
                }
            }
        ],
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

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
    "message": "You do not have the required role to access this resource."
}
```

### 404 Not Found
```json
{
    "status": false,
    "message": "Subscription not found or you don't have access to it."
}
```

### 422 Validation Error
```json
{
    "status": false,
    "message": "The given data was invalid.",
    "errors": {
        "weight": ["Weight must be at least 1."],
        "age": ["Age must be a number."]
    }
}
```

## Security

- All endpoints require authentication with a valid Sanctum token
- Users must have the `dietitian` role to access these endpoints
- Dietitians can only access subscribers assigned to them
- Input validation is performed on all update requests

## Rate Limiting

These endpoints are subject to the same rate limiting as other API endpoints in the application.

## Testing

Run the tests for dietitian functionality:

```bash
php artisan test tests/Feature/DietitianSubscriberManagementTest.php
```

## Database Seeding

To seed the database with sample data for testing:

```bash
php artisan db:seed --class=SubscriptionSeeder
```

This will create sample subscriptions with users, coaches, and dietitians for testing purposes. 