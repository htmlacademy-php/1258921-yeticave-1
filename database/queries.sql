
INSERT INTO categories (title, code) VALUES
 ('Доски и лыжи', 'boards'),
 ('Крепления', 'attachment'),
 ('Ботинки', 'boots'),
 ('Одежда', 'clothing'),
 ('Инструменты', 'tools'),
 ('Разное', 'other');

INSERT INTO users (email, name, password, contact_info) VALUES
 ('jettanyi@gmail.com', 'Jettanyi', 'P8W4AoDTpxXnQdq3DHF6', '{"phone" : "+79208883232"}'),
 ('yndele@gmail.com', 'Yndele', 'XQJhnd3Giy1JRMx6V8eH', '{"phone" : "+79998212345"}'),
 ('clor@gmail.com', 'Clor', 'tcvsQeMoAYhpcu3RFa28', '{"phone" : "+72974332275"}');


INSERT INTO lots (title, start_price, image_src, expiration_date, author_id, category_id) VALUES
  ('2014 Rossignol District Snowboard', 10999, '../../front/img/lot-1.jpg', '2026-11-04', 1, 1),
  ('DC Ply Mens 2016/2017 Snowboard', 159999, '../../front/img/lot-2.jpg', '2027-02-27', 2, 1),
  ('Крепления Union Contact Pro 2015 года размер L/XL', 8000, '../../front/img/lot-3.jpg', '2027-08-16', 3, 2),
  ('Ботинки для сноуборда DC Mutiny Charcoal', 10999, '../../front/img/lot-4.jpg', '2026-12-07', 3, 3),
  ('Куртка для сноуборда DC Mutiny Charcoal', 7500, '../../front/img/lot-5.jpg', '2028-12-15', 1, 4),
  ('Маска Oakley Canopy', 5400, '../../front/img/lot-6.jpg', '2027-01-01', 2, 6);

INSERT INTO bets (amount, user_id, lot_id) VALUES
  (11500, 1, 2),
  (12500, 3, 2),
  (23433, 2, 3);




SELECT * FROM categories;

SELECT
  l.title,
  l.start_price,
  l.image_src,
  c.title as category
FROM lots l JOIN categories c ON l.category_id = c.id
WHERE expiration_date > NOW()
ORDER BY created_at DESC;

SELECT
  l.*,
  c.title as category
  FROM lots l JOIN categories c ON l.category_id = c.id
  WHERE l.id = 1;

UPDATE lots SET title = 'Сноубордическая маска Oakley Canopy' WHERE id = 6;

SELECT
  id,
  created_at,
  amount
FROM bets
WHERE lot_id = 3
ORDER BY created_at DESC;

CREATE FULLTEXT INDEX lots_search ON lots (title, description);
