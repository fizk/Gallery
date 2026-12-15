-- 1. Artist Table
CREATE TABLE artist (
    id SERIAL PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    biography_is TEXT,
    biography_en TEXT,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);
