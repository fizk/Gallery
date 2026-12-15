
-- 7. Shop Media Table
CREATE TABLE shop_media (
    id SERIAL PRIMARY KEY,
    shop_id SERIAL,
    name TEXT NOT NULL,
    description_is TEXT,
    description_en TEXT,
    type VARCHAR(255) NOT NULL,
    role VARCHAR(255) NOT NULL,
    "order" INT,
    CONSTRAINT fk_shop
        FOREIGN KEY (shop_id) 
        REFERENCES shop (id)
);