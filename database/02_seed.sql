INSERT INTO profiles (code, name, description) VALUES
    ('ADMIN', 'Administrador', 'Acceso total: usuarios, perfiles, sucursales, tiendas y productos'),
    ('USER',  'Usuario',       'Solo puede ver el catálogo')
ON CONFLICT (code) DO NOTHING;

INSERT INTO menus (code, name, icon, url, sort_order) VALUES
    ('dashboard', 'Dashboard',  'fas fa-tachometer-alt', 'dashboard.php',              1),
    ('users',     'Usuarios',   'fas fa-users',          'modules/users/index.php',    2),
    ('profiles',  'Perfiles',   'fas fa-id-badge',       'modules/profiles/index.php', 3),
    ('branches',  'Sucursales', 'fas fa-map-marker-alt', 'modules/branches/index.php', 4),
    ('stores',    'Tiendas',    'fas fa-store',          'modules/stores/index.php',   5),
    ('products',  'Licores',    'fas fa-wine-bottle',    'modules/products/index.php', 6),
    ('shop',      'Catálogo',   'fas fa-glass-cheers',   'modules/shop/index.php',     7)
ON CONFLICT (code) DO NOTHING;

UPDATE menus SET name = 'Licores',  icon = 'fas fa-wine-bottle'  WHERE code = 'products';
UPDATE menus SET name = 'Catálogo', icon = 'fas fa-glass-cheers' WHERE code = 'shop';

INSERT INTO profile_menu (profile_id, menu_id)
SELECT p.id, m.id
  FROM profiles p
 CROSS JOIN menus m
 WHERE p.code = 'ADMIN'
ON CONFLICT ON CONSTRAINT uq_profile_menu DO NOTHING;

INSERT INTO profile_menu (profile_id, menu_id)
SELECT p.id, m.id
  FROM profiles p, menus m
 WHERE p.code = 'USER'
   AND m.code = 'shop'
ON CONFLICT ON CONSTRAINT uq_profile_menu DO NOTHING;

INSERT INTO users (profile_id, firstname, lastname, ident_number, mobile_phone, email, password, url_photo)
VALUES (
    (SELECT id FROM profiles WHERE code = 'ADMIN'),
    'Administrador',
    'Los Parceros',
    '0000000000',
    '3000000000',
    'admin@mainstore.com',
    '$2y$10$kRjN/lRdNFmh58e8FaV4QO9RYVbbib/ldBPUfplQGI/FwZkctvgcW',
    'assets/img/photos/photo_defaul.png'
)
ON CONFLICT (email) DO NOTHING;

UPDATE users
   SET profile_id = (SELECT id FROM profiles WHERE code = 'USER')
 WHERE profile_id IS NULL;

ALTER TABLE users ALTER COLUMN profile_id SET NOT NULL;

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'fk_users_profile') THEN
        ALTER TABLE users
            ADD CONSTRAINT fk_users_profile FOREIGN KEY (profile_id) REFERENCES profiles(id);
    END IF;
END $$;

UPDATE users
   SET url_photo = 'assets/img/' || url_photo
 WHERE url_photo LIKE 'photos/%';

UPDATE users
   SET url_photo = 'assets/img/photos/photo_defaul.png'
 WHERE url_photo IS NULL OR url_photo = '';

INSERT INTO countries (name, iso_code) VALUES
    ('Colombia', 'CO'),
    ('Ecuador',  'EC'),
    ('Perú',     'PE')
ON CONFLICT (name) DO NOTHING;

INSERT INTO departments (country_id, name)
SELECT c.id, d.name
  FROM (VALUES
        ('CO', 'Antioquia'),
        ('CO', 'Bogotá D.C.'),
        ('CO', 'Cundinamarca'),
        ('CO', 'Valle del Cauca'),
        ('CO', 'Atlántico'),
        ('CO', 'Nariño'),
        ('EC', 'Pichincha'),
        ('EC', 'Guayas'),
        ('PE', 'Lima'),
        ('PE', 'Arequipa')
       ) AS d(iso, name)
  JOIN countries c ON c.iso_code = d.iso
ON CONFLICT ON CONSTRAINT uq_department DO NOTHING;

INSERT INTO cities (department_id, name)
SELECT dp.id, x.city
  FROM (VALUES
        ('Antioquia',       'Medellín'),
        ('Antioquia',       'Envigado'),
        ('Antioquia',       'Itagüí'),
        ('Antioquia',       'Bello'),
        ('Antioquia',       'Rionegro'),
        ('Bogotá D.C.',     'Bogotá'),
        ('Cundinamarca',    'Soacha'),
        ('Cundinamarca',    'Chía'),
        ('Cundinamarca',    'Zipaquirá'),
        ('Valle del Cauca', 'Cali'),
        ('Valle del Cauca', 'Palmira'),
        ('Valle del Cauca', 'Buga'),
        ('Atlántico',       'Barranquilla'),
        ('Atlántico',       'Soledad'),
        ('Nariño',          'Pasto'),
        ('Pichincha',       'Quito'),
        ('Pichincha',       'Cayambe'),
        ('Guayas',          'Guayaquil'),
        ('Guayas',          'Durán'),
        ('Lima',            'Lima'),
        ('Lima',            'Huaral'),
        ('Arequipa',        'Arequipa'),
        ('Arequipa',        'Camaná')
       ) AS x(dept, city)
  JOIN departments dp ON dp.name = x.dept
ON CONFLICT ON CONSTRAINT uq_city DO NOTHING;

INSERT INTO branches (city_id, name, address, phone)
SELECT ci.id, 'Sucursal Centro Pasto', 'Calle 18 # 25-40, Centro', '602 723 0000'
  FROM cities ci
  JOIN departments dp ON dp.id = ci.department_id
 WHERE ci.name = 'Pasto' AND dp.name = 'Nariño'
   AND NOT EXISTS (SELECT 1 FROM branches WHERE name = 'Sucursal Centro Pasto');

INSERT INTO stores (branch_id, name, description, email, phone)
SELECT b.id, s.name, s.description, s.email, s.phone
  FROM branches b
 CROSS JOIN (VALUES
        ('Licores Nacionales', 'Aguardientes, rones y cervezas colombianas', 'nacionales@mainstore.com', '604 444 0001'),
        ('Licores Importados', 'Whiskies, vinos y tequilas importados',       'importados@mainstore.com', '604 444 0002')
       ) AS s(name, description, email, phone)
 WHERE b.name = 'Sucursal Centro Pasto'
   AND NOT EXISTS (SELECT 1 FROM stores st WHERE st.name = s.name);

INSERT INTO products (store_id, sku, name, description, price, stock, image_url)
SELECT st.id, p.sku, p.name, p.description, p.price, p.stock, p.image_url
  FROM (VALUES
        ('Licores Nacionales', 'NAC-001', 'Aguardiente tradicional 750 ml', 'Aguardiente anisado tradicional, botella de 750 ml.',        65900, 40, 'assets/img/products/nac-001.jpg'),
        ('Licores Nacionales', 'NAC-002', 'Ron añejo 8 años 750 ml',        'Ron añejo colombiano de 8 años, botella de 750 ml.',        89900, 25, 'assets/img/products/nac-002.jpg'),
        ('Licores Nacionales', 'NAC-003', 'Cerveza lager six pack',         'Seis cervezas lager en lata de 330 ml.',                    21900, 60, 'assets/img/products/nac-003.jpg'),
        ('Licores Importados', 'IMP-001', 'Whisky escocés 12 años 750 ml',  'Whisky escocés blended de 12 años, botella de 750 ml.',     159900, 12, 'assets/img/products/imp-001.jpg'),
        ('Licores Importados', 'IMP-002', 'Vino tinto cabernet 750 ml',     'Vino tinto cabernet sauvignon, botella de 750 ml.',         54900, 30, 'assets/img/products/imp-002.jpg'),
        ('Licores Importados', 'IMP-003', 'Tequila reposado 750 ml',        'Tequila 100% agave reposado, botella de 750 ml.',          129900,  0, 'assets/img/products/imp-003.jpg')
       ) AS p(store, sku, name, description, price, stock, image_url)
  JOIN stores st ON st.name = p.store
ON CONFLICT (sku) DO NOTHING;

