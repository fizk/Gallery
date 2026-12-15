
-- 8. Shop Artist Table
CREATE TABLE shop_artist (
    artist_id SERIAL,
    shop_id SERIAL,
    "order" INT,
    UNIQUE (artist_id, shop_id),
    CONSTRAINT fk_shop_artist
        FOREIGN KEY (artist_id) 
        REFERENCES artist (id),
    CONSTRAINT fk_artist_shop
        FOREIGN KEY (shop_id) 
        REFERENCES shop (id)
);