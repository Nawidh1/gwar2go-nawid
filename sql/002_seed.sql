-- Gear2Go seed data (Supabase Postgres)
-- Run this AFTER sql/001_init.sql in Supabase SQL Editor.
--
-- Creates:
-- - 1 demo user
-- - 12 demo listings (available)
--
-- Note: This app uses its own `users` table (NOT Supabase Auth).

begin;

-- Create demo user (id fixed so reruns are safe)
insert into users (id, email, password_hash, display_name, email_verified_at)
values (
  '11111111-1111-1111-1111-111111111111'::uuid,
  'demo@gear2go.local',
  '$2y$10$VY7kV1KQeR1v0xjM8cRzpe2QmA0I4Wg4wH2w7oN1Hn7mC1oZr6QbK', -- "demo1234" (bcrypt)
  'Demo User',
  now()
)
on conflict (email) do update
set display_name = excluded.display_name;

-- Add demo listings (use deterministic ids to allow re-run)
insert into listings (id, owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
values
  (
    '22222222-2222-2222-2222-222222222221'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'All-mountain skis (170cm)',
    'Stable all-mountain skis, great for groomers and light powder.',
    'Wintersport',
    24.99,
    'Amsterdam',
    52.3676,
    4.9041,
    '["https://images.unsplash.com/photo-1517649763962-0c623066013b?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222222'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Road bike (size M)',
    'Lightweight road bike, recently serviced. Helmet available.',
    'Fiets',
    19.50,
    'Utrecht',
    52.0907,
    5.1214,
    '["https://images.unsplash.com/photo-1520975958225-20c4f0c6f25b?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222223'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Surfboard (6’4)',
    'Funboard for small/medium waves. Includes leash.',
    'Watersport',
    15.00,
    'Haarlem',
    52.3874,
    4.6462,
    '["https://images.unsplash.com/photo-1502680390469-be75c86b636f?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222224'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Snowboard (155cm)',
    'All-round snowboard, smooth ride. Bindings included.',
    'Wintersport',
    22.00,
    'Rotterdam',
    51.9244,
    4.4777,
    '["https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222225'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Football + cones set',
    'Perfect for a training session in the park.',
    'Balsport',
    6.00,
    'The Hague',
    52.0705,
    4.3007,
    '["https://images.unsplash.com/photo-1521412644187-c49fa049e84d?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222226'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Travel backpack (60L)',
    'Comfortable 60L backpack, rain cover included.',
    'Transport & Bagage',
    9.99,
    'Eindhoven',
    51.4416,
    5.4697,
    '["https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222227'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Kayak set (2-person)',
    'Inflatable 2-person kayak with paddles and pump.',
    'Watersport',
    18.50,
    'Leiden',
    52.1601,
    4.4970,
    '["https://images.unsplash.com/photo-1473116763249-2faaef81ccda?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222228'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'City bike (size L)',
    'Comfortable city bike with lights and lock included.',
    'Fiets',
    12.00,
    'Groningen',
    53.2194,
    6.5665,
    '["https://images.unsplash.com/photo-1471506480208-91b3a4cc78be?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222229'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Padel rackets (set of 2)',
    'Two beginner-friendly rackets and balls for match play.',
    'Balsport',
    8.50,
    'Delft',
    52.0116,
    4.3571,
    '["https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222230'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Camping tent (3-person)',
    'Quick-pitch tent for weekend trips, includes groundsheet.',
    'Overige',
    11.75,
    'Zwolle',
    52.5168,
    6.0830,
    '["https://images.unsplash.com/photo-1504280390368-3971d62c4a15?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222231'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Ski helmet + goggles',
    'Warm and comfortable helmet with anti-fog goggles.',
    'Wintersport',
    10.00,
    'Breda',
    51.5719,
    4.7683,
    '["https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1200"]'::jsonb,
    'available'
  ),
  (
    '22222222-2222-2222-2222-222222222232'::uuid,
    '11111111-1111-1111-1111-111111111111'::uuid,
    'Roof box (420L)',
    'Spacious roof box, universal mounting included.',
    'Transport & Bagage',
    13.50,
    'Arnhem',
    51.9851,
    5.8987,
    '["https://images.unsplash.com/photo-1517142089942-ba376ce32a2e?w=1200"]'::jsonb,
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

