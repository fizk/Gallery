
-- 3. Exhibitions Artist Table
CREATE TABLE exhibition_artist (
    artist_id SERIAL,
    exhibition_id SERIAL,
    "order" INT,
    UNIQUE (artist_id, exhibition_id),
    CONSTRAINT fk_exhibition_artist
        FOREIGN KEY (artist_id) 
        REFERENCES artist (id),
    CONSTRAINT fk_artist_exhibition
        FOREIGN KEY (exhibition_id) 
        REFERENCES exhibition (id)
);