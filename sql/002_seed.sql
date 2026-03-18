-- Optional demo data (run after 001_init.sql)
-- Demo login: demo@gear2go.local / password

insert into users (email, password_hash, display_name, email_verified_at)
values (
  'demo@gear2go.local',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'Demo Host Moscow',
  now()
)
on conflict (email) do nothing;

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id,
  'Performance Surfboard Pro',
  'High-end board for rent in Moscow area. Includes leash.',
  'Watersport',
  35.00,
  'Moscow, Presnensky',
  55.7558,
  37.6173,
  '["https://images.unsplash.com/photo-1502680390469-be75c86b636f?w=800"]'::jsonb,
  'available'
from users u
where u.email = 'demo@gear2go.local'
  and not exists (
    select 1 from listings l
    where l.owner_user_id = u.id and l.title = 'Performance Surfboard Pro'
  );

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id,
  'All-Mountain Ski Set',
  'Skis + boots, tuned and ready.',
  'Wintersport',
  60.00,
  'Moscow, Sokolniki',
  55.7932,
  37.6794,
  '["https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=800"]'::jsonb,
  'available'
from users u
where u.email = 'demo@gear2go.local'
  and not exists (
    select 1 from listings l
    where l.owner_user_id = u.id and l.title = 'All-Mountain Ski Set'
  );

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id,
  'City Gravel Bike',
  'Light gravel bike for day trips.',
  'Fiets',
  45.00,
  'Moscow, Arbat',
  55.7520,
  37.5915,
  '["https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=800"]'::jsonb,
  'available'
from users u
where u.email = 'demo@gear2go.local'
  and not exists (
    select 1 from listings l
    where l.owner_user_id = u.id and l.title = 'City Gravel Bike'
  );
