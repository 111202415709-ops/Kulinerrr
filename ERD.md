# Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ CULINARY_PLACES : "creates"
    USERS ||--o{ REVIEWS : "writes"
    USERS ||--o{ PHOTOS : "uploads"
    USERS ||--o{ FAVORITES : "marks"

    CATEGORIES ||--o{ CULINARY_PLACES : "categorizes"

    CULINARY_PLACES ||--o{ REVIEWS : "has"
    CULINARY_PLACES ||--o{ PHOTOS : "has"
    CULINARY_PLACES ||--o{ CULINARY_PLACE_TAGS : "has"
    CULINARY_PLACES ||--o{ FAVORITES : "is_favorited_by"

    TAGS ||--o{ CULINARY_PLACE_TAGS : "is_assigned_to"

    USERS {
        int id PK
        string username
        string email
        string password
        string role
        string api_key
        boolean is_active
        datetime created_at
    }

    CULINARY_PLACES {
        int id PK
        int user_id FK
        int category_id FK
        string name
        string slug
        string address
        text description
        float latitude
        float longitude
        string phone
        string status
        float average_rating
        datetime created_at
    }

    CATEGORIES {
        int id PK
        string name
        string slug
        boolean is_active
    }

    REVIEWS {
        int id PK
        int user_id FK
        int culinary_place_id FK
        int rating
        text comment
        boolean is_approved
        datetime created_at
    }

    PHOTOS {
        int id PK
        int culinary_place_id FK
        int user_id FK
        string filename
        string caption
        boolean is_primary
        datetime created_at
    }

    TAGS {
        int id PK
        string name
        string slug
    }

    CULINARY_PLACE_TAGS {
        int culinary_place_id FK
        int tag_id FK
    }

    FAVORITES {
        int user_id FK
        int culinary_place_id FK
        datetime created_at
    }
```
