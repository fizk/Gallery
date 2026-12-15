
-- 4. Exhibitions Media Table
CREATE TABLE exhibition_media (
    id SERIAL PRIMARY KEY,
    exhibition_id SERIAL,
    name TEXT NOT NULL,
    description_is TEXT,
    description_en TEXT,
    type VARCHAR(255) NOT NULL,
    role VARCHAR(255) NOT NULL,
    "order" INT,
    CONSTRAINT fk_artist_exhibition
        FOREIGN KEY (exhibition_id) 
        REFERENCES exhibition (id)
);