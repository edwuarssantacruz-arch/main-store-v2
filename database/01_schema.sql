CREATE OR REPLACE FUNCTION set_updated_at()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at := NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TABLE IF NOT EXISTS profiles (
    id           SERIAL        PRIMARY KEY,
    code         VARCHAR(20)   NOT NULL UNIQUE,
    name         VARCHAR(80)   NOT NULL,
    description  VARCHAR(255),
    created_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    deleted_at   TIMESTAMP     NULL
);

CREATE TABLE IF NOT EXISTS menus (
    id           SERIAL        PRIMARY KEY,
    parent_id    INT           NULL REFERENCES menus(id),
    code         VARCHAR(40)   NOT NULL UNIQUE,
    name         VARCHAR(80)   NOT NULL,
    icon         VARCHAR(60)   NOT NULL DEFAULT 'fas fa-circle',
    url          VARCHAR(150)  NOT NULL,
    sort_order   INT           NOT NULL DEFAULT 0,
    created_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    deleted_at   TIMESTAMP     NULL
);

CREATE TABLE IF NOT EXISTS profile_menu (
    id           SERIAL        PRIMARY KEY,
    profile_id   INT           NOT NULL REFERENCES profiles(id),
    menu_id      INT           NOT NULL REFERENCES menus(id),
    created_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    deleted_at   TIMESTAMP     NULL,
    CONSTRAINT uq_profile_menu UNIQUE (profile_id, menu_id)
);

CREATE TABLE IF NOT EXISTS users (
    id            BIGSERIAL     PRIMARY KEY,
    profile_id    INT,
    firstname     VARCHAR(100)  NOT NULL,
    lastname      VARCHAR(100)  NOT NULL,
    ident_number  VARCHAR(20)   NOT NULL UNIQUE,
    mobile_phone  VARCHAR(20),
    email         VARCHAR(150)  NOT NULL UNIQUE,
    password      VARCHAR(255)  NOT NULL,
    url_photo     TEXT,
    birth_date    DATE,
    status        BOOLEAN       NOT NULL DEFAULT TRUE,
    created_at    TIMESTAMPTZ   NOT NULL DEFAULT NOW(),
    updated_at    TIMESTAMPTZ   NOT NULL DEFAULT NOW(),
    deleted_at    TIMESTAMPTZ   NULL
);

ALTER TABLE users ADD COLUMN IF NOT EXISTS profile_id  INT;
ALTER TABLE users ADD COLUMN IF NOT EXISTS created_at  TIMESTAMPTZ NOT NULL DEFAULT NOW();
ALTER TABLE users ADD COLUMN IF NOT EXISTS updated_at  TIMESTAMPTZ NOT NULL DEFAULT NOW();
ALTER TABLE users ADD COLUMN IF NOT EXISTS deleted_at  TIMESTAMPTZ NULL;

CREATE TABLE IF NOT EXISTS countries (
    id           SERIAL        PRIMARY KEY,
    name         VARCHAR(100)  NOT NULL UNIQUE,
    iso_code     CHAR(2)       NOT NULL UNIQUE,
    created_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    deleted_at   TIMESTAMP     NULL
);

CREATE TABLE IF NOT EXISTS departments (
    id           SERIAL        PRIMARY KEY,
    country_id   INT           NOT NULL REFERENCES countries(id),
    name         VARCHAR(100)  NOT NULL,
    created_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    deleted_at   TIMESTAMP     NULL,
    CONSTRAINT uq_department UNIQUE (country_id, name)
);

CREATE TABLE IF NOT EXISTS cities (
    id             SERIAL        PRIMARY KEY,
    department_id  INT           NOT NULL REFERENCES departments(id),
    name           VARCHAR(100)  NOT NULL,
    created_at     TIMESTAMP     NOT NULL DEFAULT NOW(),
    updated_at     TIMESTAMP     NOT NULL DEFAULT NOW(),
    deleted_at     TIMESTAMP     NULL,
    CONSTRAINT uq_city UNIQUE (department_id, name)
);

CREATE TABLE IF NOT EXISTS branches (
    id           SERIAL        PRIMARY KEY,
    city_id      INT           NOT NULL REFERENCES cities(id),
    name         VARCHAR(120)  NOT NULL,
    address      VARCHAR(200)  NOT NULL,
    phone        VARCHAR(30),
    created_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    deleted_at   TIMESTAMP     NULL
);

CREATE TABLE IF NOT EXISTS stores (
    id           SERIAL        PRIMARY KEY,
    branch_id    INT           NOT NULL REFERENCES branches(id),
    name         VARCHAR(120)  NOT NULL,
    description  VARCHAR(255),
    email        VARCHAR(120),
    phone        VARCHAR(30),
    is_active    BOOLEAN       NOT NULL DEFAULT TRUE,
    created_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMP     NOT NULL DEFAULT NOW(),
    deleted_at   TIMESTAMP     NULL
);

CREATE TABLE IF NOT EXISTS products (
    id           SERIAL         PRIMARY KEY,
    store_id     INT            NOT NULL REFERENCES stores(id),
    sku          VARCHAR(40)    NOT NULL UNIQUE,
    name         VARCHAR(150)   NOT NULL,
    description  TEXT,
    price        NUMERIC(12,2)  NOT NULL CHECK (price >= 0),
    stock        INT            NOT NULL DEFAULT 0 CHECK (stock >= 0),
    image_url    VARCHAR(500),
    is_active    BOOLEAN        NOT NULL DEFAULT TRUE,
    created_at   TIMESTAMP      NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMP      NOT NULL DEFAULT NOW(),
    deleted_at   TIMESTAMP      NULL
);

CREATE INDEX IF NOT EXISTS idx_users_profile        ON users (profile_id);
CREATE INDEX IF NOT EXISTS idx_departments_country  ON departments (country_id);
CREATE INDEX IF NOT EXISTS idx_cities_department    ON cities (department_id);
CREATE INDEX IF NOT EXISTS idx_branches_city        ON branches (city_id);
CREATE INDEX IF NOT EXISTS idx_stores_branch        ON stores (branch_id);
CREATE INDEX IF NOT EXISTS idx_products_store       ON products (store_id);

CREATE OR REPLACE TRIGGER trg_profiles_upd      BEFORE UPDATE ON profiles      FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE OR REPLACE TRIGGER trg_menus_upd         BEFORE UPDATE ON menus         FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE OR REPLACE TRIGGER trg_profile_menu_upd  BEFORE UPDATE ON profile_menu  FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE OR REPLACE TRIGGER trg_users_upd         BEFORE UPDATE ON users         FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE OR REPLACE TRIGGER trg_countries_upd     BEFORE UPDATE ON countries     FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE OR REPLACE TRIGGER trg_departments_upd   BEFORE UPDATE ON departments   FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE OR REPLACE TRIGGER trg_cities_upd        BEFORE UPDATE ON cities        FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE OR REPLACE TRIGGER trg_branches_upd      BEFORE UPDATE ON branches      FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE OR REPLACE TRIGGER trg_stores_upd        BEFORE UPDATE ON stores        FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE OR REPLACE TRIGGER trg_products_upd      BEFORE UPDATE ON products      FOR EACH ROW EXECUTE FUNCTION set_updated_at();
