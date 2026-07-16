-- MySQL dump for the portfolio project
-- Import this file in phpMyAdmin or via MySQL CLI in XAMPP

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS portfolio;
CREATE DATABASE portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  external_id VARCHAR(100) NOT NULL UNIQUE,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(100) NOT NULL,
  last_login VARCHAR(255) DEFAULT NULL,
  created_at VARCHAR(255) DEFAULT NULL,
  updated_at VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE about (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  external_id VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  headline TEXT NOT NULL,
  bio TEXT NOT NULL,
  location VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  linkedin VARCHAR(255) DEFAULT NULL,
  availability VARCHAR(50) DEFAULT NULL,
  resume_url VARCHAR(255) DEFAULT NULL,
  stats_json JSON NOT NULL,
  created_at VARCHAR(255) DEFAULT NULL,
  updated_at VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE projects (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  external_id VARCHAR(100) NOT NULL UNIQUE,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL,
  category VARCHAR(100) NOT NULL,
  type VARCHAR(100) NOT NULL,
  short_description TEXT NOT NULL,
  description TEXT NOT NULL,
  thumbnail VARCHAR(255) DEFAULT NULL,
  tech_stack_json JSON NOT NULL,
  live_url VARCHAR(255) DEFAULT NULL,
  source_code VARCHAR(255) DEFAULT NULL,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  status VARCHAR(100) NOT NULL DEFAULT 'published',
  project_order INT NOT NULL DEFAULT 0,
  created_at VARCHAR(255) DEFAULT NULL,
  updated_at VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE experiences (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  external_id VARCHAR(100) NOT NULL UNIQUE,
  company VARCHAR(255) NOT NULL,
  role VARCHAR(255) NOT NULL,
  type VARCHAR(100) NOT NULL,
  location VARCHAR(255) NOT NULL,
  start_date VARCHAR(50) NOT NULL,
  end_date VARCHAR(50) DEFAULT NULL,
  current_flag TINYINT(1) NOT NULL DEFAULT 0,
  description TEXT NOT NULL,
  tags_json JSON NOT NULL,
  scene VARCHAR(100) DEFAULT NULL,
  experience_order INT NOT NULL DEFAULT 0,
  created_at VARCHAR(255) DEFAULT NULL,
  updated_at VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE skills (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  external_id VARCHAR(100) NOT NULL UNIQUE,
  category VARCHAR(255) NOT NULL,
  color VARCHAR(50) DEFAULT NULL,
  skill_order INT NOT NULL DEFAULT 0,
  items_json JSON NOT NULL,
  created_at VARCHAR(255) DEFAULT NULL,
  updated_at VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE leads (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  external_id VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  service VARCHAR(255) DEFAULT NULL,
  message TEXT NOT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'new',
  ip VARCHAR(100) DEFAULT NULL,
  created_at VARCHAR(255) DEFAULT NULL,
  updated_at VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tokens (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  token VARCHAR(255) NOT NULL,
  user_id VARCHAR(100) DEFAULT NULL,
  role VARCHAR(100) DEFAULT NULL,
  expires_at VARCHAR(255) DEFAULT NULL,
  created_at VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (external_id, username, email, password, role, last_login, created_at, updated_at)
VALUES (
  'user_001',
  'admin',
  'admin@hammad.dev',
  '$2y$10$GEB3Uqp76XuW4RIgG82R9uXbTLym0u5m7BSwUdX46kdgbdn2Ji6li',
  'super-admin',
  NULL,
  '2025-01-01T00:00:00+00:00',
  '2026-07-16T21:03:54+02:00'
);

INSERT INTO about (external_id, name, headline, bio, location, email, linkedin, availability, resume_url, stats_json, created_at, updated_at)
VALUES (
  'about_001',
  'Hammad Ali Khan',
  'Entrepreneur & Tech Founder | Amazon PPC & Digital Growth',
  'I help Amazon sellers eliminate wasted ad spend and scale profitably.',
  'Multan, Punjab, Pakistan',
  'hammadalikhan6455@gmail.com',
  'https://www.linkedin.com/in/hammad-alikhan-b313692bb',
  'available',
  '',
  '[{"label":"Monthly Ad Budget","value":"$50K","suffix":"/mo"},{"label":"ACoS Reduction","value":"40%","suffix":""},{"label":"PPC Accounts","value":"15+","suffix":""},{"label":"First-Month Sales","value":"10K+","suffix":""}]',
  '2025-01-01T00:00:00+00:00',
  '2026-07-16T18:12:56+02:00'
);

INSERT INTO projects (external_id, title, slug, category, type, short_description, description, thumbnail, tech_stack_json, live_url, source_code, featured, status, project_order, created_at, updated_at)
VALUES
  (
    'proj_001',
    'Aqualift Store',
    'aqualift-store',
    'ecommerce',
    'live',
    'Full-stack e-commerce storefront with product catalog and checkout.',
    'Custom Shopify storefront with Meta Ads integration and conversion optimization.',
    '',
    '["Shopify","Tailwind CSS","Meta Ads"]',
    'https://www.aqualift.store',
    '',
    1,
    'published',
    1,
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'proj_002',
    'Deenhub',
    'deenhub',
    'saas',
    'live',
    'Islamic content platform with community-driven CMS.',
    'Platform featuring articles, resources, and community content management.',
    '',
    '["WordPress","SEO","Content Strategy"]',
    'https://deenhub.info',
    '',
    1,
    'published',
    2,
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'proj_003',
    'Sulaiman Enterprises',
    'sulaiman-enterprises',
    'construction',
    'source',
    'Construction and interior design company website.',
    'Premium construction website with navy/copper branding, scroll reveals, and lead capture.',
    '',
    '["Tailwind CSS","Vanilla JS","EmailJS"]',
    '',
    '',
    0,
    'published',
    3,
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'proj_004',
    'LoadEdge Dispatch',
    'loadedge-dispatch',
    'logistics',
    'case-study',
    'Social media growth strategy for a US freight company.',
    'Built organic pipeline targeting owner-operators and fleet managers.',
    '',
    '["LinkedIn","Facebook Ads","Analytics"]',
    '',
    '',
    0,
    'published',
    4,
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  );

INSERT INTO experiences (external_id, company, role, type, location, start_date, end_date, current_flag, description, tags_json, scene, experience_order, created_at, updated_at)
VALUES
  (
    'exp_001',
    'LoadEdge Dispatch & Logistics',
    'Social Media Manager',
    'freelance',
    'Remote',
    '2026-01-01',
    NULL,
    1,
    'Managing digital presence for a US freight dispatching company. Building brand awareness across LinkedIn, Facebook and Instagram to connect carriers and shippers.',
    '["LinkedIn Growth","Content Strategy","Freight Industry"]',
    'truck',
    1,
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'exp_002',
    'Skillsrator',
    'Amazon PPC Specialist',
    'freelance',
    'Punjab, Pakistan',
    '2025-01-01',
    NULL,
    1,
    'Reduced ACoS 40% in 30 days for a beauty client. Launched a private label to 10K+ first month. Managing 15+ accounts across US and UK with $50K/mo ad budgets.',
    '["SP/SB/SD","Bid Strategy","ROAS Scaling"]',
    'amazon',
    2,
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'exp_003',
    'TikTok Shop',
    'Virtual Assistant',
    'freelance',
    'Multan, Pakistan',
    '2022-11-01',
    NULL,
    1,
    'Full-service TikTok Shop VA covering product listings, order management, creator outreach, and ad campaign support.',
    '["TikTok Ads","Shop Management","Creator Outreach"]',
    'tiktok',
    3,
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'exp_004',
    'WarpMill Technologies',
    'SDO',
    'contract',
    'Houston, Texas (Remote)',
    '2025-11-01',
    NULL,
    1,
    'Hotel management systems, inbound and outbound services, and e-commerce operations for a US-based tech company.',
    '["Hotel Ops","E-Commerce","Remote"]',
    'warpmill',
    4,
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'exp_005',
    'JKSM Pepsi Cola Bottlers Multan',
    'Production Supervisor',
    'full-time',
    'Multan, Pakistan',
    '2019-04-01',
    '2024-05-01',
    0,
    'Supervised production branch at one of Pakistan largest beverage bottling operations. Built the operational discipline that now drives every ad account.',
    '["Production Ops","Team Leadership","Quality Control"]',
    'factory',
    5,
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  );

INSERT INTO skills (external_id, category, color, skill_order, items_json, created_at, updated_at)
VALUES
  (
    'skill_001',
    'Amazon & E-Commerce',
    '#6366F1',
    1,
    '[{"name":"Amazon PPC","proficiency":95,"highlighted":true},{"name":"Keyword Research","proficiency":92,"highlighted":true},{"name":"SP/SB/SD Campaigns","proficiency":95,"highlighted":false},{"name":"ACoS Optimisation","proficiency":90,"highlighted":false},{"name":"Private Label Launch","proficiency":88,"highlighted":false},{"name":"Shopify","proficiency":78,"highlighted":false}]',
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'skill_002',
    'Social & Digital Marketing',
    '#22D3EE',
    2,
    '[{"name":"Meta Ads","proficiency":85,"highlighted":true},{"name":"TikTok Ads","proficiency":82,"highlighted":false},{"name":"TikTok Shop","proficiency":88,"highlighted":false},{"name":"LinkedIn Strategy","proficiency":80,"highlighted":false},{"name":"Content Creation","proficiency":85,"highlighted":false},{"name":"Lead Generation","proficiency":82,"highlighted":false}]',
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'skill_003',
    'Tech & Development',
    '#C084FC',
    3,
    '[{"name":"React.js","proficiency":78,"highlighted":true},{"name":"Node.js","proficiency":75,"highlighted":false},{"name":"MongoDB","proficiency":72,"highlighted":false},{"name":"Tailwind CSS","proficiency":82,"highlighted":false},{"name":"REST APIs","proficiency":74,"highlighted":false}]',
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  ),
  (
    'skill_004',
    'Operations & Management',
    '#FB923C',
    4,
    '[{"name":"Team Leadership","proficiency":88,"highlighted":false},{"name":"Process Optimisation","proficiency":85,"highlighted":false},{"name":"Quality Control","proficiency":84,"highlighted":false},{"name":"Budget Management","proficiency":82,"highlighted":false}]',
    '2025-01-01T00:00:00+00:00',
    '2025-01-01T00:00:00+00:00'
  );

INSERT INTO leads (external_id, name, email, service, message, status, ip, created_at, updated_at)
VALUES (
  '6a592ab761a479.68794079',
  'hammad ali',
  'hammad@gmail.com',
  'amazon-ppc',
  'need help',
  'new',
  '::1',
  '2026-07-16T21:02:15+02:00',
  '2026-07-16T21:02:15+02:00'
);
