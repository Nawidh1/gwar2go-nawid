-- Gear2Go seed data (Supabase Postgres)
-- Run this AFTER sql/001_init.sql in Supabase SQL Editor.
--
-- Creates:
-- - 3 demo users
-- - 30 demo listings (available) across all 6 categories
--
-- Note: This app uses its own `users` table (NOT Supabase Auth).

begin;

-- ───────────────────────────────────────────────
-- Demo users (fixed ids so reruns are safe)
-- ───────────────────────────────────────────────

insert into users (id, email, password_hash, display_name, email_verified_at)
values
  (
    '11111111-1111-1111-1111-111111111111'::uuid,
    'demo@gear2go.local',
    '$2y$10$VY7kV1KQeR1v0xjM8cRzpe2QmA0I4Wg4wH2w7oN1Hn7mC1oZr6QbK',
    'Demo User',
    now()
  ),
  (
    '11111111-1111-1111-1111-111111111112'::uuid,
    'alex@gear2go.local',
    '$2y$10$VY7kV1KQeR1v0xjM8cRzpe2QmA0I4Wg4wH2w7oN1Hn7mC1oZr6QbK',
    'Alex Outdoor',
    now()
  ),
  (
    '11111111-1111-1111-1111-111111111113'::uuid,
    'lisa@gear2go.local',
    '$2y$10$VY7kV1KQeR1v0xjM8cRzpe2QmA0I4Wg4wH2w7oN1Hn7mC1oZr6QbK',
    'Lisa van Berg',
    now()
  )
on conflict (email) do update
set display_name = excluded.display_name;

-- ───────────────────────────────────────────────
-- Demo listings (deterministic ids, safe re-run)
-- ───────────────────────────────────────────────

insert into listings (id, owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
values

  -- ============================================================
  --  WINTERSPORT
  -- ============================================================

  (
    '22222222-2222-2222-2222-222222222221'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'All-mountain skis (170cm)',
    'Stable all-mountain skis, great for groomers and light powder. Bindings adjustable to any boot size.',
    'Wintersport',
    24.99,
    'Amsterdam',
    52.3676, 4.9041,
    '["https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222224'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Snowboard (155cm)',
    'All-round snowboard, smooth ride on any terrain. Bindings included, fits EU 40-45.',
    'Wintersport',
    22.00,
    'Rotterdam',
    51.9244, 4.4777,
    '["https://images.unsplash.com/photo-1673031822095-b360acd29fb0?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222231'::uuid,
    '11111111-1111-1111-1111-111111111112'::uuid,
    'Ski helmet + goggles',
    'Warm and comfortable helmet (size M/L) with anti-fog goggles. MIPS protection system.',
    'Wintersport',
    10.00,
    'Breda',
    51.5719, 4.7683,
    '["https://images.unsplash.com/photo-1743275532239-1bcbf7f5f8e3?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222235'::uuid,
    '11111111-1111-1111-1111-111111111113'::uuid,
    'Ice skates (size 42)',
    'Classic hockey-style ice skates in great condition. Freshly sharpened blades, comfortable inner padding.',
    'Wintersport',
    8.50,
    'Tilburg',
    51.5555, 5.0913,
    '["https://images.unsplash.com/photo-1448716061616-5856dfdb900e?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222247'::uuid,
    '11111111-1111-1111-1111-111111111112'::uuid,
    'Ski boot bag + helmet bag',
    'Padded ski boot bag that fits any boot up to size 48. Separate helmet compartment with ventilation.',
    'Wintersport',
    5.00,
    'Amersfoort',
    52.1561, 5.3878,
    '["https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1200&q=80","https://images.unsplash.com/photo-1743275532239-1bcbf7f5f8e3?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),

  -- ============================================================
  --  WATERSPORT
  -- ============================================================

  (
    '22222222-2222-2222-2222-222222222223'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Surfboard (6''4)',
    'Funboard for small/medium waves. Includes leash and board bag.',
    'Watersport',
    15.00,
    'Haarlem',
    52.3874, 4.6462,
    '["https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222227'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Kayak set (2-person)',
    'Inflatable 2-person kayak with paddles, pump and dry bag. Sets up in 10 minutes.',
    'Watersport',
    18.50,
    'Leiden',
    52.1601, 4.4970,
    '["https://images.unsplash.com/photo-1473116763249-2faaef81ccda?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222233'::uuid,
    '11111111-1111-1111-1111-111111111112'::uuid,
    'Stand-Up Paddleboard (SUP)',
    'Inflatable all-round SUP board (10''6) with adjustable paddle, pump and carry bag. Perfect for calm water and small waves.',
    'Watersport',
    14.00,
    'Den Haag',
    52.0705, 4.3007,
    '["https://images.unsplash.com/photo-1757721158872-cc4e0dabebca?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222234'::uuid,
    '11111111-1111-1111-1111-111111111113'::uuid,
    'Snorkel & mask set',
    'Professional snorkel set with tempered glass mask and dry-top snorkel. Anti-fog coating, fits most faces.',
    'Watersport',
    7.50,
    'Haarlem',
    52.3874, 4.6462,
    '["https://images.unsplash.com/photo-1534081333815-ae5019106622?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222248'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Waterski set (pair)',
    'Combo waterskis suitable for beginners and intermediate riders. Adjustable bindings, 170cm length.',
    'Watersport',
    20.00,
    'Almere',
    52.3508, 5.2647,
    '["https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=1200&q=80","https://images.unsplash.com/photo-1534081333815-ae5019106622?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),

  -- ============================================================
  --  FIETS
  -- ============================================================

  (
    '22222222-2222-2222-2222-222222222222'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Road bike (size M)',
    'Lightweight road bike, recently serviced. Shimano groupset, helmet available on request.',
    'Fiets',
    19.50,
    'Utrecht',
    52.0907, 5.1214,
    '["https://images.unsplash.com/photo-1757990174276-8314534c146a?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222228'::uuid,
    '11111111-1111-1111-1111-111111111112'::uuid,
    'City bike (size L)',
    'Comfortable city bike with LED lights, lock and basket included. 7-speed Shimano hub gear.',
    'Fiets',
    12.00,
    'Groningen',
    53.2194, 6.5665,
    '["https://images.unsplash.com/photo-1471506480208-91b3a4cc78be?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222236'::uuid,
    '11111111-1111-1111-1111-111111111113'::uuid,
    'Mountain bike (29er, size L)',
    'Full-suspension mountain bike with hydraulic disc brakes. Perfect for forest trails and off-road rides.',
    'Fiets',
    23.00,
    'Nijmegen',
    51.8126, 5.8372,
    '["https://images.unsplash.com/photo-1444491741275-3747c53c99b4?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222237'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Kids balance bike (2-5 yr)',
    'Lightweight balance bike for toddlers. Adjustable seat height, safety grips and helmet included.',
    'Fiets',
    5.00,
    'Amsterdam',
    52.3676, 4.9041,
    '["https://images.unsplash.com/photo-1711762730779-e1b161cbbba6?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222249'::uuid,
    '11111111-1111-1111-1111-111111111112'::uuid,
    'Gravel bike (size M)',
    'Versatile gravel bike with drop bars and wide clearance for 40mm tires. Great for mixed terrain adventures.',
    'Fiets',
    21.00,
    'Hilversum',
    52.2292, 5.1764,
    '["https://images.unsplash.com/photo-1679470009532-a9b3082659e6?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),

  -- ============================================================
  --  BALSPORT
  -- ============================================================

  (
    '22222222-2222-2222-2222-222222222225'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Football + cones set',
    'Match-quality football with 12 training cones and a pump. Perfect for a session in the park.',
    'Balsport',
    6.00,
    'The Hague',
    52.0705, 4.3007,
    '["https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222229'::uuid,
    '11111111-1111-1111-1111-111111111113'::uuid,
    'Padel rackets (set of 2)',
    'Two beginner-friendly padel rackets and 3 balls for match play. Comfortable grip, lightweight carbon frame.',
    'Balsport',
    8.50,
    'Delft',
    52.0116, 4.3571,
    '["https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222238'::uuid,
    '11111111-1111-1111-1111-111111111112'::uuid,
    'Tennis racket + balls (set)',
    'Two intermediate-level tennis rackets with a can of 4 balls and carry bag. Freshly restrung.',
    'Balsport',
    9.00,
    'Amstelveen',
    52.3015, 4.8614,
    '["https://images.unsplash.com/photo-1739134472056-8164f74227d8?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222239'::uuid,
    '11111111-1111-1111-1111-111111111113'::uuid,
    'Basketball (indoor/outdoor)',
    'Spalding official-size basketball, suitable for indoor courts and outdoor play. Great grip, properly inflated.',
    'Balsport',
    4.50,
    'Rotterdam',
    51.9244, 4.4777,
    '["https://images.unsplash.com/photo-1762860799648-0a957a2e51a6?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222240'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Beach volleyball + net set',
    'Portable beach volleyball set with regulation net, ball, boundary lines and carry bag. Sets up in 5 minutes.',
    'Balsport',
    11.00,
    'Scheveningen',
    52.1084, 4.2727,
    '["https://images.unsplash.com/photo-1569292567780-6f2f28e89615?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),

  -- ============================================================
  --  OVERIGE
  -- ============================================================

  (
    '22222222-2222-2222-2222-222222222230'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Camping tent (3-person)',
    'Quick-pitch tent for weekend trips. Includes groundsheet, rain fly and repair kit. Waterproof up to 3000mm.',
    'Overige',
    11.75,
    'Zwolle',
    52.5168, 6.0830,
    '["https://images.unsplash.com/photo-1476041800959-2f6bb412c8ce?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222241'::uuid,
    '11111111-1111-1111-1111-111111111112'::uuid,
    'Yoga & fitness kit',
    'Complete home workout set: yoga mat, 2 dumbbells (3kg each), resistance band and foam roller. Great for travel.',
    'Overige',
    6.50,
    'Utrecht',
    52.0907, 5.1214,
    '["https://images.unsplash.com/photo-1591291621164-2c6367723315?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222242'::uuid,
    '11111111-1111-1111-1111-111111111113'::uuid,
    'Trekking poles (pair)',
    'Lightweight aluminium trekking poles with cork grips. Adjustable 65-135cm, anti-shock tips included.',
    'Overige',
    5.50,
    'Arnhem',
    51.9851, 5.8987,
    '["https://images.unsplash.com/photo-1504280317859-9c6cce36bca8?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222243'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Hiking day pack (25L)',
    'Lightweight day pack with rain cover, hydration sleeve and hip belt. Ideal for day hikes in the hills.',
    'Overige',
    7.00,
    'Maastricht',
    50.8514, 5.6910,
    '["https://images.unsplash.com/photo-1762375212854-3d516e202b9d?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222250'::uuid,
    '11111111-1111-1111-1111-111111111112'::uuid,
    'Slackline set (15m)',
    'Complete slackline kit with tree protectors and ratchet tensioner. Beginner-friendly 50mm wide line.',
    'Overige',
    8.00,
    'Groningen',
    53.2194, 6.5665,
    '["https://images.unsplash.com/photo-1476041800959-2f6bb412c8ce?auto=format&fit=crop&w=1200&q=80","https://images.unsplash.com/photo-1504280317859-9c6cce36bca8?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),

  -- ============================================================
  --  TRANSPORT & BAGAGE
  -- ============================================================

  (
    '22222222-2222-2222-2222-222222222226'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Travel backpack (60L)',
    'Comfortable 60L backpack with adjustable torso length, rain cover and lockable zippers.',
    'Transport & Bagage',
    9.99,
    'Eindhoven',
    51.4416, 5.4697,
    '["https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222232'::uuid,
    '11111111-1111-1111-1111-111111111113'::uuid,
    'Roof box (420L)',
    'Spacious roof box with universal mounting system. Fits most roof bars, dual-side opening.',
    'Transport & Bagage',
    13.50,
    'Arnhem',
    51.9851, 5.8987,
    '["https://images.unsplash.com/photo-1517142089942-ba376ce32a2e?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222244'::uuid,
    '11111111-1111-1111-1111-111111111112'::uuid,
    'Hard-shell suitcase (cabin)',
    'Lightweight cabin-size hard-shell suitcase with TSA lock and 360-degree spinner wheels. 55x40x20cm.',
    'Transport & Bagage',
    8.00,
    'Amsterdam',
    52.3676, 4.9041,
    '["https://images.unsplash.com/photo-1631729311503-6cdcfcf2bc93?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222245'::uuid,
    '11111111-1111-1111-1111-111111111113'::uuid,
    'Trekking backpack (65L)',
    'Professional 65L trekking backpack with integrated rain cover, sleeping bag compartment and side pockets for poles.',
    'Transport & Bagage',
    11.50,
    'Eindhoven',
    51.4416, 5.4697,
    '["https://images.unsplash.com/photo-1771849316197-2b1f3f49b651?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222246'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Bike transport bag',
    'Padded bike transport bag for road or mountain bikes. Wheel pockets, frame protection and shoulder strap.',
    'Transport & Bagage',
    10.00,
    'Utrecht',
    52.0907, 5.1214,
    '["https://images.unsplash.com/photo-1757990174276-8314534c146a?auto=format&fit=crop&w=1200&q=80","https://images.unsplash.com/photo-1471506480208-91b3a4cc78be?auto=format&fit=crop&w=1200&q=80"]'::jsonb,
    'available'
  )

on conflict (id) do update
set
  title = excluded.title,
  description = excluded.description,
  category = excluded.category,
  price_per_day = excluded.price_per_day,
  location_text = excluded.location_text,
  lat = excluded.lat,
  lng = excluded.lng,
  photos = excluded.photos,
  status = excluded.status;

commit;
