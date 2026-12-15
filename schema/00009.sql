-- 8. User Table
CREATE TABLE "user" (
    id SERIAL PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email  VARCHAR(250) NOT NULL,
    password  VARCHAR(250) NOT NULL,
    active boolean not null default true,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);
