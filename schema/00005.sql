-- 5. Announcement Table
CREATE TABLE announcement (
    id SERIAL PRIMARY KEY,
    title_is VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    description_is TEXT,
    description_en TEXT,
    media_name TEXT,
    media_type TEXT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT valid_dates CHECK (end_date >= start_date)
);
