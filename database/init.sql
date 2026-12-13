-- La base de datos la crea Docker a partir de POSTGRES_DB (.env); este script solo crea las tablas y los datos de ejemplo.

DROP TABLE IF EXISTS "productos";
DROP SEQUENCE IF EXISTS productos_id_seq;
DROP TABLE IF EXISTS "user_roles";
DROP TABLE IF EXISTS "usuarios";
DROP SEQUENCE IF EXISTS usuarios_id_seq;
DROP TABLE IF EXISTS "categorias";

-- La secuencia empieza en 8 porque tenemos 7 productos iniciales.
CREATE SEQUENCE productos_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 START 8 CACHE 1;

CREATE TABLE "productos"
(
    "is_deleted"   boolean          DEFAULT false,
    "precio"       double precision DEFAULT '0.0',
    "stock"        integer          DEFAULT '0',
    "created_at"   timestamp        DEFAULT CURRENT_TIMESTAMP           NOT NULL,
    "id"           bigint           DEFAULT nextval('productos_id_seq') NOT NULL,
    "updated_at"   timestamp        DEFAULT CURRENT_TIMESTAMP           NOT NULL,
    "categoria_id" uuid,
    "uuid"         uuid                                                 NOT NULL,
    "descripcion"  character varying(255),
    "imagen"       text             DEFAULT 'https://placehold.co/150',
    "marca"        character varying(255),
    "modelo"       character varying(255),
    CONSTRAINT "productos_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "productos_uuid_key" UNIQUE ("uuid")
) WITH (oids = false);


INSERT INTO "productos" ("is_deleted", "precio", "stock", "created_at", "id", "updated_at", "categoria_id", "uuid",
                         "descripcion", "imagen", "marca", "modelo")
VALUES ('f', 12.95, 15, '2023-11-02 11:43:24.722473', 1, '2026-12-13 14:45:04',
        'bb51d00d-13fb-4b09-acc9-948185636f79', '19135792-b778-441f-871e-d6e6096e0ddc',
        'Bloque de yoga de corcho natural con mandala',
        'http://localhost:8080/uploads/19135792-b778-441f-871e-d6e6096e0ddc.jpeg',
        'Prana', 'Bloque Namasté'),

       ('f', 34.95, 6, '2023-11-02 11:43:24.722473', 2, '2026-12-13 14:59:37',
        '9def16db-362b-44c4-9fc9-77117758b5b0', '662ed342-de99-45c6-8463-446989aab9c8',
        'Cuenco tibetano con grabado',
        'http://localhost:8080/uploads/662ed342-de99-45c6-8463-446989aab9c8.png',
        'Ananda', 'Cuenco Om'),

       ('f', 39.95, 8, '2023-11-02 11:43:24.722473', 3, '2026-12-13 15:04:29',
        'bb51d00d-13fb-4b09-acc9-948185636f79', 'b79182ad-91c3-46e8-90b9-268164596a72',
        'Cojín cilíndrico de apoyo para yoga restaurativo',
        'http://localhost:8080/uploads/b79182ad-91c3-46e8-90b9-268164596a72.jpeg',
        'Ganesha', 'Bolster Sakura'),

       ('f', 4.95, 30, '2023-11-02 11:43:24.722473', 4, '2026-12-13 15:09:51',
        '6dbcbf5e-8e1c-47cc-8578-7b0a33ebc154', '4fa72b3f-dca2-4fd8-b803-dffacf148c10',
        'Incienso natural de sándalo en varillas. Caja de 20 unidades.',
        'http://localhost:8080/uploads/4fa72b3f-dca2-4fd8-b803-dffacf148c10.jpeg',
        'Sattva', 'Incienso Sándalo'),

       ('f', 19.95, 12, '2023-11-02 11:43:24.722473', 5, '2026-12-13 15:12:21',
        '8c5c06ba-49d6-46b6-85cc-8246c0f362bc', '1e2584d8-db52-45da-b2d6-4203637ea78e',
        'Japa mala de cuentas multicolor inspirado en los siete chakras',
        'http://localhost:8080/uploads/1e2584d8-db52-45da-b2d6-4203637ea78e.jpeg',
        'Shanti', 'Mala 7 Chakras'),

       ('f', 25.5, 20, '2026-12-10 19:31:24', 6, '2026-12-13 15:00:45',
        'd69cf3db-b77d-4181-b3cd-5ca8107fb6a9', '0fb806c5-56ff-4563-ba2a-791690bd3371',
        'Esterilla de yoga antideslizante',
        'http://localhost:8080/uploads/0fb806c5-56ff-4563-ba2a-791690bd3371.jpeg',
        'Ganesha', 'Esterilla Lotus'),

       ('f', 29.95, 8, '2026-12-10 22:10:28', 7, '2026-12-13 11:35:17',
        '8c5c06ba-49d6-46b6-85cc-8246c0f362bc', 'c179d8a3-34d7-4d89-9b2e-02ba754fb47a',
        'Cojín de meditación',
        'http://localhost:8080/uploads/c179d8a3-34d7-4d89-9b2e-02ba754fb47a.jpeg',
        'Ganesha', 'Zafu Luna');



CREATE TABLE "user_roles"
(
    "user_id" bigint NOT NULL,
    "roles"   character varying(255) NOT NULL,
    CONSTRAINT "user_roles_pkey" PRIMARY KEY ("user_id", "roles")
) WITH (oids = false);

INSERT INTO "user_roles" ("user_id", "roles")
VALUES (1, 'USER'),
       (1, 'ADMIN'),
       (2, 'USER'),
       (3, 'USER');

CREATE SEQUENCE usuarios_id_seq INCREMENT 1 MINVALUE 1 MAXVALUE 9223372036854775807 START 5 CACHE 1;

CREATE TABLE "usuarios"
(
    "is_deleted" boolean   DEFAULT false,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP          NOT NULL,
    "id"         bigint    DEFAULT nextval('usuarios_id_seq') NOT NULL,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP          NOT NULL,
    "apellidos"  character varying(255)                       NOT NULL,
    "email"      character varying(255)                       NOT NULL,
    "nombre"     character varying(255)                       NOT NULL,
    "password"   character varying(255)                       NOT NULL,
    "username"   character varying(255)                       NOT NULL,
    CONSTRAINT "usuarios_email_key" UNIQUE ("email"),
    CONSTRAINT "usuarios_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "usuarios_username_key" UNIQUE ("username")
) WITH (oids = false);

-- Usuario: admin / Contraseña: Admin1
-- Usuario: user / Contraseña: User1
-- Usuario: test / Contraseña: Test1
-- Usuario: otro / Contraseña: Otro1 (sin rol)


INSERT INTO "usuarios" ("is_deleted", "created_at", "id", "updated_at", "apellidos", "email", "nombre", "password",
                        "username")
VALUES ('f', '2023-11-02 11:43:24.724871', 1, '2023-11-02 11:43:24.724871', 'Admin Admin', 'admin@prueba.net', 'Admin',
        '$2a$10$vPaqZvZkz6jhb7U7k/V/v.5vprfNdOnh4sxi/qpPRkYTzPmFlI9p2', 'admin'),
       ('f', '2023-11-02 11:43:24.730431', 2, '2023-11-02 11:43:24.730431', 'User User', 'user@prueba.net', 'User',
        '$2a$12$RUq2ScW1Kiizu5K4gKoK4OTz80.DWaruhdyfi2lZCB.KeuXTBh0S.', 'user'),
       ('f', '2023-11-02 11:43:24.733552', 3, '2023-11-02 11:43:24.733552', 'Test Test', 'test@prueba.net', 'Test',
        '$2a$10$Pd1yyq2NowcsDf4Cpf/ZXObYFkcycswqHAqBndE1wWJvYwRxlb.Pu', 'test'),
       ('f', '2023-11-02 11:43:24.736674', 4, '2023-11-02 11:43:24.736674', 'Otro Otro', 'otro@prueba.net', 'otro',
        '$2a$12$3Q4.UZbvBMBEvIwwjGEjae/zrIr6S50NusUlBcCNmBd2382eyU0bS', 'otro');


CREATE TABLE "categorias"
(
    "is_deleted" boolean   DEFAULT false,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "id"         uuid                                NOT NULL,
    "nombre"     character varying(255)              NOT NULL,
    CONSTRAINT "categorias_nombre_key" UNIQUE ("nombre"),
    CONSTRAINT "categorias_pkey" PRIMARY KEY ("id")
) WITH (oids = false);


INSERT INTO "categorias" ("is_deleted", "created_at", "updated_at", "id", "nombre")
VALUES ('f', '2023-11-02 11:43:24.717712', '2023-11-02 11:43:24.717712',
        'd69cf3db-b77d-4181-b3cd-5ca8107fb6a9', 'ESTERILLAS'),

       ('f', '2023-11-02 11:43:24.717712', '2023-11-02 11:43:24.717712',
        '6dbcbf5e-8e1c-47cc-8578-7b0a33ebc154', 'AROMATERAPIA'),

       ('f', '2023-11-02 11:43:24.717712', '2023-11-02 11:43:24.717712',
        '9def16db-362b-44c4-9fc9-77117758b5b0', 'SONOTERAPIA'),

       ('f', '2023-11-02 11:43:24.717712', '2023-11-02 11:43:24.717712',
        '8c5c06ba-49d6-46b6-85cc-8246c0f362bc', 'MEDITACIÓN'),

       ('f', '2023-11-02 11:43:24.717712', '2023-11-02 11:43:24.717712',
        'bb51d00d-13fb-4b09-acc9-948185636f79', 'ACCESORIOS');


ALTER TABLE ONLY "productos"
    ADD CONSTRAINT "fk2fwq10nwymfv7fumctxt9vpgb" FOREIGN KEY (categoria_id) REFERENCES categorias (id) NOT DEFERRABLE;

ALTER TABLE ONLY "user_roles"
    ADD CONSTRAINT "fk2chxp26bnpqjibydrikgq4t9e" FOREIGN KEY (user_id) REFERENCES usuarios (id) NOT DEFERRABLE;
