--
-- PostgreSQL database dump
--

\restrict m9h3Xta6E7Sz1XWzuy0sSCcZpPwsxwS3oPL2v8CpQNtHrpRMr93FeuBAI7hsvJp

-- Dumped from database version 16.14
-- Dumped by pg_dump version 16.14

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: articles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.articles (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    title character varying(255) NOT NULL,
    kicker character varying(60) NOT NULL,
    published_on date NOT NULL,
    scene character varying(16) NOT NULL,
    excerpt text NOT NULL,
    body text NOT NULL,
    is_published boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: articles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.articles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: articles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.articles_id_seq OWNED BY public.articles.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: newsletter_subscribers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.newsletter_subscribers (
    id bigint NOT NULL,
    email character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: newsletter_subscribers_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.newsletter_subscribers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: newsletter_subscribers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.newsletter_subscribers_id_seq OWNED BY public.newsletter_subscribers.id;


--
-- Name: order_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.order_items (
    id bigint NOT NULL,
    order_id bigint NOT NULL,
    product_id bigint,
    product_name character varying(255) NOT NULL,
    color character varying(16) NOT NULL,
    size character varying(8) NOT NULL,
    quantity smallint NOT NULL,
    unit_price integer NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: order_items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.order_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: order_items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.order_items_id_seq OWNED BY public.order_items.id;


--
-- Name: orders; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.orders (
    id bigint NOT NULL,
    number character varying(255) NOT NULL,
    user_id bigint,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    phone character varying(255) NOT NULL,
    address character varying(255) NOT NULL,
    city character varying(255) NOT NULL,
    province character varying(255) NOT NULL,
    postal_code character varying(12) NOT NULL,
    shipping_method character varying(8) NOT NULL,
    shipping_cost integer NOT NULL,
    payment_method character varying(255) NOT NULL,
    subtotal bigint NOT NULL,
    total bigint NOT NULL,
    status character varying(255) DEFAULT 'Processing'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: orders_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.orders_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: orders_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.orders_id_seq OWNED BY public.orders.id;


--
-- Name: pages; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pages (
    id bigint NOT NULL,
    key character varying(255) NOT NULL,
    title character varying(255) NOT NULL,
    nav_label character varying(40) NOT NULL,
    body text NOT NULL,
    "position" smallint DEFAULT '0'::smallint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: pages_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pages_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pages_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pages_id_seq OWNED BY public.pages.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: products; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.products (
    id bigint NOT NULL,
    slug character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    category character varying(255) NOT NULL,
    gender character varying(16) NOT NULL,
    collection character varying(32) NOT NULL,
    price integer NOT NULL,
    colors json NOT NULL,
    sizes json NOT NULL,
    is_new boolean DEFAULT false NOT NULL,
    is_bestseller boolean DEFAULT false NOT NULL,
    type character varying(16) NOT NULL,
    description text NOT NULL,
    material character varying(255) NOT NULL,
    "position" smallint DEFAULT '0'::smallint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: products_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.products_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: products_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.products_id_seq OWNED BY public.products.id;


--
-- Name: ride_signups; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.ride_signups (
    id bigint NOT NULL,
    city character varying(255) NOT NULL,
    user_id bigint,
    session_id character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: ride_signups_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.ride_signups_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: ride_signups_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.ride_signups_id_seq OWNED BY public.ride_signups.id;


--
-- Name: rides; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rides (
    id bigint NOT NULL,
    city character varying(255) NOT NULL,
    ride_date date NOT NULL,
    start_point character varying(255) NOT NULL,
    distance_km smallint NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: rides_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.rides_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: rides_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.rides_id_seq OWNED BY public.rides.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: settings; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.settings (
    key character varying(255) NOT NULL,
    value text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    default_size character varying(8) DEFAULT 'M'::character varying NOT NULL,
    is_admin boolean DEFAULT false NOT NULL
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: wishlist_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.wishlist_items (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    product_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: wishlist_items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.wishlist_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: wishlist_items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.wishlist_items_id_seq OWNED BY public.wishlist_items.id;


--
-- Name: articles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles ALTER COLUMN id SET DEFAULT nextval('public.articles_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: newsletter_subscribers id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.newsletter_subscribers ALTER COLUMN id SET DEFAULT nextval('public.newsletter_subscribers_id_seq'::regclass);


--
-- Name: order_items id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_items ALTER COLUMN id SET DEFAULT nextval('public.order_items_id_seq'::regclass);


--
-- Name: orders id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders ALTER COLUMN id SET DEFAULT nextval('public.orders_id_seq'::regclass);


--
-- Name: pages id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pages ALTER COLUMN id SET DEFAULT nextval('public.pages_id_seq'::regclass);


--
-- Name: products id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products ALTER COLUMN id SET DEFAULT nextval('public.products_id_seq'::regclass);


--
-- Name: ride_signups id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ride_signups ALTER COLUMN id SET DEFAULT nextval('public.ride_signups_id_seq'::regclass);


--
-- Name: rides id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rides ALTER COLUMN id SET DEFAULT nextval('public.rides_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: wishlist_items id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.wishlist_items ALTER COLUMN id SET DEFAULT nextval('public.wishlist_items_id_seq'::regclass);


--
-- Data for Name: articles; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.articles (id, slug, title, kicker, published_on, scene, excerpt, body, is_published, created_at, updated_at) FROM stdin;
1	dawn-patrol	Dawn patrol on the Puncak climb	Ride report	2026-12-12	alps	Leaving Jakarta at 4 a.m. to beat the traffic, the heat and the clouds. Notes from the most popular climb in West Java.	The alarm goes at 3:30. By four the group is rolling out of the south of the city, lights blinking, the streets still wet from last night's rain. It is the only window in the week when the road belongs to us.\n\nBy the time the gradient begins, the sky behind the tea plantations has turned from charcoal to grey to a thin, pale gold. Conversation stops. Everyone finds their own rhythm and their own small battle with the climb.\n\nAt the top there is kopi tubruk, fried bananas and a view that makes the early start make sense. Then the descent, the traffic, and a working day that feels a little lighter than it should.	t	2026-12-21 09:17:12	2026-12-21 09:17:12
2	city-after-dark	The city after dark	Culture	2026-11-28	city	Why night rides became the social heart of urban cycling, and what we learned designing the Nocturne collection.	When the roads cool down and the office towers empty, the city opens up. Night rides have become the easiest way to meet other riders: no long drive to a start point, just a meeting place and a loop.\n\nRiding at night changes what kit needs to do. Visibility comes first, but we did not want riders to look like road workers. The answer was reflective yarn woven into the fabric itself, dark by day and bright in a headlight.\n\nNocturne is the result of a year of Thursday rides, a lot of photographs taken with a flash, and some honest feedback from drivers.	t	2026-12-21 09:17:12	2026-12-21 09:17:12
3	coffee-stop	In praise of the coffee stop	Lifestyle	2026-11-09	coffee	The ride is the excuse. A short essay on the most important twenty minutes of any Sunday.	Every group ride has a destination, and it is almost never the top of a hill. It is a café with a bike rack, a counter that knows the order and a table big enough for eight helmets.\n\nThe coffee stop is where plans for the next ride are made, where the newer riders get absorbed into the group, and where the pace of the morning is quietly forgiven.\n\nOff Duty grew out of this table. Heavier cottons, relaxed cuts and a musette for the pastries you promised to bring home.	t	2026-12-21 09:17:12	2026-12-21 09:17:12
4	fit-guide	How a bib short should fit	Tech	2026-10-21	core	Compression, chamois position and strap tension: a short guide to choosing your size.	A good bib short should feel slightly too tight when you stand up straight. On the bike, in a riding position, the fit relaxes and the fabric supports the muscle rather than squeezing it.\n\nThe chamois should sit where you sit, with no gap at the front and no bunching behind. If it moves, size down; if the straps dig into your shoulders, size up or try a longer torso.\n\nUse our size guide as a starting point, then ride in them. Unworn kit can be returned within 30 days.	t	2026-12-21 09:17:12	2026-12-21 09:17:12
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2026_12_21_000001_create_store_tables	1
5	2026_12_22_000001_create_cms_tables	2
\.


--
-- Data for Name: newsletter_subscribers; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.newsletter_subscribers (id, email, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: order_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.order_items (id, order_id, product_id, product_name, color, size, quantity, unit_price, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: orders; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.orders (id, number, user_id, name, email, phone, address, city, province, postal_code, shipping_method, shipping_cost, payment_method, subtotal, total, status, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: pages; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.pages (id, key, title, nav_label, body, "position", created_at, updated_at) FROM stdin;
1	about	About PEDALACID	About	<p>PEDALACID is a premium cycling apparel and lifestyle brand built around one idea: kit should perform at the highest level and still feel like it belongs to the people who wear it.</p>\n<h3>What we make</h3>\n<p>Race-fit jerseys and bib shorts, weather layers, base layers, accessories and off-bike pieces. A small, considered range that we refine every season rather than replace.</p>\n<h3>How we make it</h3>\n<p>We work with specialist knitting mills and sewing partners, test every product on long rides in heat, rain and mountain cold, and use recycled fibres wherever performance allows.</p>	0	2026-12-21 09:17:12	2026-12-21 09:17:12
2	contact	Contact us	Contact us	<p>We usually reply within one working day.</p>\n<h3>Customer care</h3>\n<p>Email: hello@pedalacid.com<br>WhatsApp: +62 812 0000 0000<br>Monday to Friday, 09:00–18:00 WIB</p>\n<h3>Showroom</h3>\n<p>Visits by appointment. Ask our team for the address and opening times.</p>\n<p class="note">Contact details shown are placeholders for this concept store.</p>	1	2026-12-21 09:17:12	2026-12-21 09:17:12
3	shipping	Shipping & returns	Shipping & returns	<h3>Shipping</h3>\n<p>Regular delivery (3–5 working days) is {shipping_reg}, free on orders over {free_shipping}. Express delivery (1–2 working days) is {shipping_exp}. Orders placed before 14:00 WIB ship the same day.</p>\n<h3>Returns</h3>\n<p>Return unworn items with tags attached within 30 days for a full refund or exchange. Bib shorts must be returned with the hygiene liner in place.</p>\n<h3>Crash replacement</h3>\n<p>Damaged your bibs in a crash within two years of purchase? Send us a photo and we'll replace them at 50% off.</p>	2	2026-12-21 09:17:12	2026-12-21 09:17:12
4	size	Size guide	Size guide	<p>Body measurements in centimetres. Measure over light clothing.</p>	3	2026-12-21 09:17:12	2026-12-21 09:17:12
5	faq	FAQ	FAQ	<details class="ac"><summary>How does PEDALACID kit fit?</summary><div class="acb">Jerseys and bibs are race fit: close to the body without restricting movement. Casual pieces are relaxed. Check the size guide on each product.</div></details>\n<details class="ac"><summary>Do you ship outside Indonesia?</summary><div class="acb">Not yet. International shipping across Southeast Asia is planned for 2027.</div></details>\n<details class="ac"><summary>How should I wash my kit?</summary><div class="acb">Inside out at 30 °C, no fabric softener, no tumble dryer. Hang to dry out of direct sun.</div></details>\n<details class="ac"><summary>Can I change or cancel my order?</summary><div class="acb">Contact us within 2 hours of ordering and we will update it before it ships.</div></details>\n<details class="ac"><summary>Which payment methods do you accept?</summary><div class="acb">Bank transfer, major e-wallets and QRIS.</div></details>	4	2026-12-21 09:17:12	2026-12-21 09:17:12
6	privacy	Privacy policy	Privacy	<p>We collect only the information needed to process orders, deliver products and, if you choose, send our newsletter. We never sell personal data.</p>\n<h3>What we collect</h3>\n<p>Name, contact details, delivery address and order history. Payment details are handled by our payment provider and never stored by us.</p>\n<h3>Your choices</h3>\n<p>You can unsubscribe from emails at any time and ask us to export or delete your data by contacting customer care.</p>	5	2026-12-21 09:17:12	2026-12-21 09:17:12
7	terms	Terms & conditions	Terms	<p>By ordering from PEDALACID you agree to these terms. Prices are shown in Indonesian rupiah and include VAT. We may refuse or cancel orders in case of pricing errors or stock issues, with a full refund.</p>\n<h3>Warranty</h3>\n<p>All products carry a one-year warranty against manufacturing defects. Normal wear, crash damage (outside the crash replacement scheme) and misuse are not covered.</p>	6	2026-12-21 09:17:12	2026-12-21 09:17:12
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: products; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.products (id, slug, name, category, gender, collection, price, colors, sizes, is_new, is_bestseller, type, description, material, "position", created_at, updated_at) FROM stdin;
1	j-core	Core Aero Jersey	Cycling Jersey	men	core	1450000	["black","offwhite","lime"]	["XS","S","M","L","XL","XXL"]	t	t	jersey	A race-cut jersey with a dimpled aero front panel and featherlight mesh back. Laser-cut sleeves sit flat on the arm, while three rear pockets and a zipped valuables pocket carry everything for a full day out.	78% recycled polyamide, 22% elastane. Aero knit front, open-mesh back panel.	0	2026-12-21 08:55:32	2026-12-21 08:55:32
2	j-core-w	Core Aero Jersey Women	Cycling Jersey	women	core	1450000	["black","slate","offwhite"]	["XS","S","M","L","XL","XXL"]	f	t	jersey	Our race cut, patterned for women: a shorter torso, softer collar and tapered waist that sits close without pinching. The same aero front and ventilated back as the original.	78% recycled polyamide, 22% elastane. Aero knit front, open-mesh back panel.	1	2026-12-21 08:55:32	2026-12-21 08:55:32
3	j-alt	Altitude Lightweight Jersey	Cycling Jersey	unisex	altitude	1650000	["offwhite","sand","charcoal"]	["XS","S","M","L","XL","XXL"]	t	f	jersey	At 98 grams, the lightest jersey we make. A semi-sheer waffle knit dumps heat on long climbs and dries almost as fast as you can sweat into it.	100% recycled polyester waffle knit, 85 g/m². UPF 30.	2	2026-12-21 08:55:32	2026-12-21 08:55:32
4	j-noc	Nocturne Reflective Jersey	Cycling Jersey	men	nocturne	1750000	["black","charcoal"]	["XS","S","M","L","XL","XXL"]	f	t	jersey	A dark jersey that lights up under headlights. Reflective yarn is woven through the chest band and pockets, invisible by day, bright at night.	82% polyamide, 18% elastane with woven retro-reflective yarn.	3	2026-12-21 08:55:32	2026-12-21 08:55:32
5	j-crit	Crit Stripe Jersey	Cycling Jersey	women	core	1550000	["lime","black"]	["XS","S","M","L","XL","XXL"]	t	f	jersey	Built for fast group rides and Tuesday-night crits. A wide chest stripe, compression-fit sleeves and a full-length hidden zip.	76% recycled polyamide, 24% elastane. Compression sleeve knit.	4	2026-12-21 08:55:32	2026-12-21 08:55:32
6	b-core	Core Bib Shorts	Bib Shorts	men	core	1850000	["black"]	["XS","S","M","L","XL","XXL"]	f	t	bib	Our best-selling bibs. A dense compression leg, wide laser-cut grippers and an Italian-made multi-density chamois tested on six-hour days.	72% polyamide, 28% elastane, 240 g/m² matte compression. Elastic Interface® chamois.	5	2026-12-21 08:55:32	2026-12-21 08:55:32
7	b-core-w	Core Bib Shorts Women	Bib Shorts	women	core	1850000	["black","charcoal"]	["XS","S","M","L","XL","XXL"]	f	f	bib	A women-specific chamois and a clip-free halter back that makes nature breaks simple, without taking the bibs off.	72% polyamide, 28% elastane, 240 g/m² matte compression. Women-specific chamois.	6	2026-12-21 08:55:32	2026-12-21 08:55:32
8	b-alt	Altitude Cargo Bib	Bib Shorts	unisex	altitude	2150000	["charcoal","olive"]	["XS","S","M","L","XL","XXL"]	t	f	bib	Two mesh thigh pockets and a back pocket for gels, a phone or a rain cape. Made for unsupported mountain days and gravel detours.	68% recycled polyamide, 32% elastane. Mesh cargo pockets.	7	2026-12-21 08:55:32	2026-12-21 08:55:32
9	b-therm	Nocturne Thermal Bib Tights	Bib Shorts	unisex	nocturne	2350000	["black"]	["XS","S","M","L","XL","XXL"]	f	f	bib	A brushed fleece-back fabric that keeps cold, damp air out on early starts, with reflective ankle panels for visibility.	80% polyamide, 20% elastane brushed thermal, 280 g/m².	8	2026-12-21 08:55:32	2026-12-21 08:55:32
10	k-shell	Storm Shell Jacket	Cycling Jackets	unisex	nocturne	2950000	["black","lime"]	["XS","S","M","L","XL","XXL"]	f	t	jacket	A fully seam-taped, three-layer shell that packs into its own pocket. Waterproof to 20,000 mm, with a dropped tail and reflective back panel.	3-layer recycled nylon, 20K/20K waterproof breathable membrane.	9	2026-12-21 08:55:32	2026-12-21 08:55:32
11	k-wind	Altitude Wind Jacket	Cycling Jackets	unisex	altitude	2250000	["offwhite","slate"]	["XS","S","M","L","XL","XXL"]	t	f	jacket	A windproof front with an air-permeable back for descents after a hot climb. Weighs 110 grams and fits in a jersey pocket.	100% recycled ripstop polyamide, DWR finish.	10	2026-12-21 08:55:32	2026-12-21 08:55:32
12	k-gilet	Packable Gilet	Cycling Jackets	unisex	core	1550000	["lime","black","charcoal"]	["XS","S","M","L","XL","XXL"]	f	f	gilet	Wind-blocking front, full-mesh back. The piece you take on every ride and never regret.	100% polyamide front, polyester mesh back. DWR finish.	11	2026-12-21 08:55:32	2026-12-21 08:55:32
13	l-mesh	Mesh Base Layer SS	Base Layers	men	core	650000	["white","black"]	["XS","S","M","L","XL","XXL"]	f	f	base	An open-mesh base layer that moves sweat off the skin fast. Flat seams throughout so nothing rubs under a race jersey.	100% recycled polypropylene mesh.	12	2026-12-21 08:55:32	2026-12-21 08:55:32
14	l-merino	Merino Base Layer LS	Base Layers	unisex	altitude	1150000	["charcoal","offwhite"]	["XS","S","M","L","XL","XXL"]	t	f	baselong	Fine 150 g/m² merino for cold starts and shoulder seasons. Naturally odour-resistant, warm when damp.	100% merino wool, 17.5 micron, 150 g/m².	13	2026-12-21 08:55:32	2026-12-21 08:55:32
15	l-sl	Sleeveless Base Layer Women	Base Layers	women	core	550000	["white","black"]	["XS","S","M","L","XL","XXL"]	f	f	base	A racerback cut that disappears under a jersey, with a soft stretch-mesh body.	100% recycled polypropylene mesh.	14	2026-12-21 08:55:32	2026-12-21 08:55:32
16	a-cap	Signature Cycling Cap	Cycling Accessories	unisex	core	350000	["black","lime","offwhite"]	["One size"]	f	t	cap	The classic four-panel cotton cap with a short, flippable peak. Under a helmet or at the café.	100% cotton twill, cotton sweatband.	15	2026-12-21 08:55:32	2026-12-21 08:55:32
17	a-socks	Crew Socks	Cycling Accessories	unisex	core	250000	["black","white","lime"]	["S\\/M","L\\/XL"]	t	f	socks	A 15 cm cuff, ribbed arch support and a thin, quick-dry foot that fits any shoe.	65% recycled nylon, 30% polypropylene, 5% elastane.	16	2026-12-21 08:55:32	2026-12-21 08:55:32
18	a-socks-n	Nocturne Reflective Socks	Cycling Accessories	unisex	nocturne	280000	["black"]	["S\\/M","L\\/XL"]	f	f	socks	Reflective yarn knitted into the cuff, where headlights catch the movement of your pedal stroke.	62% recycled nylon, 30% polypropylene, 8% reflective yarn.	17	2026-12-21 08:55:32	2026-12-21 08:55:32
19	a-bottle	Bidon 650 ml	Cycling Accessories	unisex	core	180000	["black","offwhite"]	["One size"]	f	f	bottle	A soft-squeeze, BPA-free bottle with a high-flow valve. Fits every standard cage.	BPA-free LDPE, PP valve. 650 ml.	18	2026-12-21 08:55:32	2026-12-21 08:55:32
20	a-musette	Cotton Musette	Cycling Accessories	unisex	offduty	320000	["offwhite","black"]	["One size"]	f	f	musette	The feed bag from the pro peloton, made for market runs and café stops. Long strap, wide opening.	100% cotton canvas, 280 g/m².	19	2026-12-21 08:55:32	2026-12-21 08:55:32
21	c-tee	Off Duty Heavy Tee	Casual Cycling Apparel	unisex	offduty	550000	["offwhite","black","lime"]	["XS","S","M","L","XL","XXL"]	f	t	tee	A 240 g/m² boxy tee with a small chest mark and a big back print. Built to wash a hundred times.	100% organic cotton, 240 g/m².	20	2026-12-21 08:55:32	2026-12-21 08:55:32
22	c-crew	Café Crewneck	Casual Cycling Apparel	unisex	offduty	950000	["charcoal","sand"]	["XS","S","M","L","XL","XXL"]	t	f	crew	Loopback cotton fleece with a relaxed fit and ribbed cuffs. Post-ride, pre-coffee, all day.	100% organic cotton loopback, 400 g/m².	21	2026-12-21 08:55:32	2026-12-21 08:55:32
23	c-ls	Club Long Sleeve Tee	Casual Cycling Apparel	unisex	offduty	650000	["black","offwhite"]	["XS","S","M","L","XL","XXL"]	f	f	crew	A mid-weight long sleeve with the club crest at the chest. For the ride home and everything after.	100% organic cotton, 220 g/m².	22	2026-12-21 08:55:32	2026-12-21 08:55:32
\.


--
-- Data for Name: ride_signups; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.ride_signups (id, city, user_id, session_id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: rides; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rides (id, city, ride_date, start_point, distance_km, is_active, created_at, updated_at) FROM stdin;
1	Jakarta	2027-01-10	Bundaran HI, Central Jakarta	42	t	2026-12-21 09:17:12	2026-12-21 09:17:12
2	Bandung	2027-01-24	Gedung Sate, Bandung	58	t	2026-12-21 09:17:12	2026-12-21 09:17:12
3	Bali	2027-02-07	Sanur Beach Promenade	64	t	2026-12-21 09:17:12	2026-12-21 09:17:12
4	Yogyakarta	2027-02-21	Tugu Yogyakarta	50	t	2026-12-21 09:17:12	2026-12-21 09:17:12
\.


--
-- Data for Name: settings; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.settings (key, value, created_at, updated_at) FROM stdin;
hero_title	RIDE BEYOND	2026-12-21 09:19:23	2026-12-21 09:19:23
hero_title_em	LIMITS.	2026-12-21 09:19:23	2026-12-21 09:19:23
hero_subtitle	Engineered for the ride.\nDesigned for the culture.	2026-12-21 09:19:23	2026-12-21 09:19:23
hero_cta	SHOP COLLECTION	2026-12-21 09:19:23	2026-12-21 09:19:23
marquee	Free shipping across Indonesia over Rp 1.500.000\n30-day free returns\nNew: Nocturne reflective collection\nSunday social ride · Jakarta 10.01.\n2-year crash replacement on bibs	2026-12-21 09:19:23	2026-12-21 09:19:23
statement	Kit that disappears on the bike, so all that is left is the road ahead and the people riding beside you.	2026-12-21 09:19:23	2026-12-21 09:19:23
free_shipping	1500000	2026-12-21 09:19:23	2026-12-21 09:19:23
shipping_reg	35000	2026-12-21 09:19:23	2026-12-21 09:19:23
shipping_exp	75000	2026-12-21 09:19:23	2026-12-21 09:19:23
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, default_size, is_admin) FROM stdin;
\.


--
-- Data for Name: wishlist_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.wishlist_items (id, user_id, product_id, created_at, updated_at) FROM stdin;
\.


--
-- Name: articles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.articles_id_seq', 4, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 5, true);


--
-- Name: newsletter_subscribers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.newsletter_subscribers_id_seq', 1, false);


--
-- Name: order_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.order_items_id_seq', 1, false);


--
-- Name: orders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.orders_id_seq', 1, false);


--
-- Name: pages_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pages_id_seq', 7, true);


--
-- Name: products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.products_id_seq', 23, true);


--
-- Name: ride_signups_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.ride_signups_id_seq', 1, false);


--
-- Name: rides_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.rides_id_seq', 4, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 1, false);


--
-- Name: wishlist_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.wishlist_items_id_seq', 1, false);


--
-- Name: articles articles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles
    ADD CONSTRAINT articles_pkey PRIMARY KEY (id);


--
-- Name: articles articles_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles
    ADD CONSTRAINT articles_slug_unique UNIQUE (slug);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: newsletter_subscribers newsletter_subscribers_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.newsletter_subscribers
    ADD CONSTRAINT newsletter_subscribers_email_unique UNIQUE (email);


--
-- Name: newsletter_subscribers newsletter_subscribers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.newsletter_subscribers
    ADD CONSTRAINT newsletter_subscribers_pkey PRIMARY KEY (id);


--
-- Name: order_items order_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_items
    ADD CONSTRAINT order_items_pkey PRIMARY KEY (id);


--
-- Name: orders orders_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_number_unique UNIQUE (number);


--
-- Name: orders orders_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_pkey PRIMARY KEY (id);


--
-- Name: pages pages_key_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pages
    ADD CONSTRAINT pages_key_unique UNIQUE (key);


--
-- Name: pages pages_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pages
    ADD CONSTRAINT pages_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: products products_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_pkey PRIMARY KEY (id);


--
-- Name: products products_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_slug_unique UNIQUE (slug);


--
-- Name: ride_signups ride_signups_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ride_signups
    ADD CONSTRAINT ride_signups_pkey PRIMARY KEY (id);


--
-- Name: rides rides_city_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rides
    ADD CONSTRAINT rides_city_unique UNIQUE (city);


--
-- Name: rides rides_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rides
    ADD CONSTRAINT rides_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: settings settings_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.settings
    ADD CONSTRAINT settings_pkey PRIMARY KEY (key);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: wishlist_items wishlist_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.wishlist_items
    ADD CONSTRAINT wishlist_items_pkey PRIMARY KEY (id);


--
-- Name: wishlist_items wishlist_items_user_id_product_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.wishlist_items
    ADD CONSTRAINT wishlist_items_user_id_product_id_unique UNIQUE (user_id, product_id);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: products_category_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_category_index ON public.products USING btree (category);


--
-- Name: products_collection_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_collection_index ON public.products USING btree (collection);


--
-- Name: products_gender_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_gender_index ON public.products USING btree (gender);


--
-- Name: ride_signups_session_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX ride_signups_session_id_index ON public.ride_signups USING btree (session_id);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: order_items order_items_order_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_items
    ADD CONSTRAINT order_items_order_id_foreign FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: order_items order_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_items
    ADD CONSTRAINT order_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: orders orders_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: ride_signups ride_signups_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ride_signups
    ADD CONSTRAINT ride_signups_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: wishlist_items wishlist_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.wishlist_items
    ADD CONSTRAINT wishlist_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: wishlist_items wishlist_items_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.wishlist_items
    ADD CONSTRAINT wishlist_items_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict m9h3Xta6E7Sz1XWzuy0sSCcZpPwsxwS3oPL2v8CpQNtHrpRMr93FeuBAI7hsvJp

