-- Optional demo data for proof of concept (run after 001_init.sql)
-- All demo logins use password: password
-- Locations: Netherlands (Amsterdam, Rotterdam, Utrecht, etc.)
-- Demo: demo@gear2go.local | Others: anna@, boris@, maria@, ivan@, lisa@gear2go.local

insert into users (email, password_hash, display_name, email_verified_at)
values
  ('demo@gear2go.local',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Demo Host',         now()),
  ('anna@gear2go.local',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Anna K.',           now()),
  ('boris@gear2go.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Boris M.',          now()),
  ('maria@gear2go.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Maria S.',          now()),
  ('ivan@gear2go.local',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ivan P.',           now()),
  ('lisa@gear2go.local',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lisa V.',           now())
on conflict (email) do nothing;

-- Demo's listings
insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Performance Surfboard Pro', 'High-end board for rent. Includes leash.', 'Watersport', 35.00, 'Amsterdam, Centrum', 52.3676, 4.9041, '["https://images.unsplash.com/photo-1502680390469-be75c86b636f?w=800"]'::jsonb, 'available'
from users u where u.email = 'demo@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Performance Surfboard Pro');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'All-Mountain Ski Set', 'Skis + boots, tuned and ready.', 'Wintersport', 60.00, 'Amsterdam, Zuid', 52.3376, 4.8722, '["https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=800"]'::jsonb, 'available'
from users u where u.email = 'demo@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'All-Mountain Ski Set');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'City Gravel Bike', 'Light gravel bike for day trips.', 'Fiets', 45.00, 'Amsterdam, Jordaan', 52.3732, 4.8798, '["https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=800"]'::jsonb, 'available'
from users u where u.email = 'demo@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'City Gravel Bike');

-- Anna's listings
insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Stand-Up Paddle Board', 'Stable SUP for lakes and calm water. Paddle included.', 'Watersport', 28.00, 'Rotterdam, Centrum', 51.9225, 4.4792, '["https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800"]'::jsonb, 'available'
from users u where u.email = 'anna@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Stand-Up Paddle Board');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Tennis Racket Pro', 'Wilson racket, great for intermediate players.', 'Balsport', 15.00, 'Rotterdam, Kralingen', 51.9289, 4.5089, '["https://images.unsplash.com/photo-1554068865-24cecd4e34b8?w=800"]'::jsonb, 'available'
from users u where u.email = 'anna@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Tennis Racket Pro');

-- Boris's listings
insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Snowboard + Boots', 'Burton board, size 42 boots. Good for park.', 'Wintersport', 55.00, 'Utrecht, Binnenstad', 52.0907, 5.1214, '["https://images.unsplash.com/photo-1519904981063-b0cf448d479e?w=800"]'::jsonb, 'available'
from users u where u.email = 'boris@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Snowboard + Boots');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Mountain Bike Hardtail', '26" hardtail for trails. Disc brakes.', 'Fiets', 50.00, 'Utrecht, Oost', 52.0956, 5.1356, '["https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?w=800"]'::jsonb, 'available'
from users u where u.email = 'boris@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Mountain Bike Hardtail');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Hockey Gear Set', 'Full set: helmet, pads, stick. Adult M.', 'Balsport', 40.00, 'Den Haag, Centrum', 52.0705, 4.3007, '["https://images.unsplash.com/photo-1587280501635-68a0e82cd5ff?w=800"]'::jsonb, 'available'
from users u where u.email = 'boris@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Hockey Gear Set');

-- Maria's listings
insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Kayak Double', 'Two-person kayak with paddles. Life vests included.', 'Watersport', 65.00, 'Den Haag, Scheveningen', 52.1045, 4.2756, '["https://images.unsplash.com/photo-1605649487212-47bdab064df7?w=800"]'::jsonb, 'available'
from users u where u.email = 'maria@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Kayak Double');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Yoga Mat & Blocks', 'Eco mat + 2 blocks. Perfect for home practice.', 'Overige', 8.00, 'Haarlem, Centrum', 52.3874, 4.6462, '["https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=800"]'::jsonb, 'available'
from users u where u.email = 'maria@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Yoga Mat & Blocks');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Travel Backpack 40L', 'Hiking backpack, rain cover included.', 'Transport & Bagage', 18.00, 'Leiden, Centrum', 52.1601, 4.4970, '["https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800"]'::jsonb, 'available'
from users u where u.email = 'maria@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Travel Backpack 40L');

-- Ivan's listings
insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Cross-Country Skis', 'Classic skis + poles. Size 42 boots.', 'Wintersport', 35.00, 'Eindhoven, Centrum', 51.4416, 5.4697, '["https://images.unsplash.com/photo-1551524559-8af4e6624178?w=800"]'::jsonb, 'available'
from users u where u.email = 'ivan@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Cross-Country Skis');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Football + Pump', 'Official size 5 ball. Good condition.', 'Balsport', 10.00, 'Eindhoven, Woensel', 51.4521, 5.4789, '["https://images.unsplash.com/photo-1614632537197-38a17061c2bd?w=800"]'::jsonb, 'available'
from users u where u.email = 'ivan@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Football + Pump');

-- Lisa's listings
insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Road Bike Carbon', 'Light carbon frame. Clip-in pedals optional.', 'Fiets', 75.00, 'Groningen, Centrum', 53.2194, 6.5665, '["https://images.unsplash.com/photo-1532298229144-0ec0c57515c7?w=800"]'::jsonb, 'available'
from users u where u.email = 'lisa@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Road Bike Carbon');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Dumbbells Set 2x10kg', 'Rubber coated. For home gym.', 'Overige', 12.00, 'Maastricht, Centrum', 50.8514, 5.6910, '["https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=800"]'::jsonb, 'available'
from users u where u.email = 'lisa@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Dumbbells Set 2x10kg');

insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
select u.id, 'Gear Duffel Bag', 'Large duffel for skis or boards. Sturdy zipper.', 'Transport & Bagage', 14.00, 'Nijmegen, Centrum', 51.8426, 5.8532, '["https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800"]'::jsonb, 'available'
from users u where u.email = 'lisa@gear2go.local'
  and not exists (select 1 from listings l where l.owner_user_id = u.id and l.title = 'Gear Duffel Bag');

-- Placeholder messages: people messaging demo about demo's listings (so demo's inbox has content)
insert into messages (listing_id, from_user_id, to_user_id, body)
select l.id, sender.id, demo.id, 'Hi, is this still available next weekend? I would love to rent it.'
from listings l
join users demo on demo.id = l.owner_user_id and demo.email = 'demo@gear2go.local'
join users sender on sender.email = 'anna@gear2go.local'
where l.title = 'Performance Surfboard Pro'
  and not exists (select 1 from messages m where m.listing_id = l.id and m.from_user_id = sender.id and m.body like 'Hi, is this still available next weekend?%')
limit 1;

insert into messages (listing_id, from_user_id, to_user_id, body)
select l.id, sender.id, demo.id, 'Can I pick it up Friday morning? Thanks!'
from listings l
join users demo on demo.id = l.owner_user_id and demo.email = 'demo@gear2go.local'
join users sender on sender.email = 'boris@gear2go.local'
where l.title = 'All-Mountain Ski Set'
  and not exists (select 1 from messages m where m.listing_id = l.id and m.from_user_id = sender.id and m.body like 'Can I pick it up Friday morning?%')
limit 1;

insert into messages (listing_id, from_user_id, to_user_id, body)
select l.id, sender.id, demo.id, 'Interested in the bike for a day trip. Do you have a lock?'
from listings l
join users demo on demo.id = l.owner_user_id and demo.email = 'demo@gear2go.local'
join users sender on sender.email = 'maria@gear2go.local'
where l.title = 'City Gravel Bike'
  and not exists (select 1 from messages m where m.listing_id = l.id and m.from_user_id = sender.id and m.body like 'Interested in the bike for a day trip.%')
limit 1;

insert into messages (listing_id, from_user_id, to_user_id, body)
select l.id, sender.id, demo.id, 'Would you do a discount for 3 days? Cheers, Ivan'
from listings l
join users demo on demo.id = l.owner_user_id and demo.email = 'demo@gear2go.local'
join users sender on sender.email = 'ivan@gear2go.local'
where l.title = 'Performance Surfboard Pro'
  and not exists (select 1 from messages m where m.listing_id = l.id and m.from_user_id = sender.id and m.body like 'Would you do a discount for 3 days?%')
limit 1;

insert into messages (listing_id, from_user_id, to_user_id, body)
select l.id, sender.id, anna.id, 'Hi Anna, is the paddle board available this Saturday?'
from listings l
join users anna on anna.id = l.owner_user_id and anna.email = 'anna@gear2go.local'
join users sender on sender.email = 'demo@gear2go.local'
where l.title = 'Stand-Up Paddle Board'
  and not exists (select 1 from messages m where m.listing_id = l.id and m.from_user_id = sender.id and m.body like 'Hi Anna, is the paddle board available%')
limit 1;

-- Placeholder reviews (approved) so profile pages show ratings and comments
insert into reviews (reviewer_user_id, reviewed_user_id, rating, comment, status)
select reviewer.id, reviewed.id, 5, 'Smooth rental, gear was in great shape. Would rent again!', 'approved'
from users reviewer, users reviewed
where reviewer.email = 'anna@gear2go.local' and reviewed.email = 'demo@gear2go.local'
  and not exists (select 1 from reviews r where r.reviewer_user_id = reviewer.id and r.reviewed_user_id = reviewed.id and r.comment like 'Smooth rental, gear was in great shape.%');

insert into reviews (reviewer_user_id, reviewed_user_id, rating, comment, status)
select reviewer.id, reviewed.id, 4, 'Demo was very responsive. Skis were perfect for the weekend.', 'approved'
from users reviewer, users reviewed
where reviewer.email = 'boris@gear2go.local' and reviewed.email = 'demo@gear2go.local'
  and not exists (select 1 from reviews r where r.reviewer_user_id = reviewer.id and r.reviewed_user_id = reviewed.id and r.comment like 'Demo was very responsive.%');

insert into reviews (reviewer_user_id, reviewed_user_id, rating, comment, status)
select reviewer.id, reviewed.id, 5, 'Super friendly host. Bike was exactly as described.', 'approved'
from users reviewer, users reviewed
where reviewer.email = 'maria@gear2go.local' and reviewed.email = 'demo@gear2go.local'
  and not exists (select 1 from reviews r where r.reviewer_user_id = reviewer.id and r.reviewed_user_id = reviewed.id and r.comment like 'Super friendly host.%');

insert into reviews (reviewer_user_id, reviewed_user_id, rating, comment, status)
select reviewer.id, reviewed.id, 4, 'Great experience. Would recommend Demo to anyone.', 'approved'
from users reviewer, users reviewed
where reviewer.email = 'demo@gear2go.local' and reviewed.email = 'anna@gear2go.local'
  and not exists (select 1 from reviews r where r.reviewer_user_id = reviewer.id and r.reviewed_user_id = reviewed.id and r.comment like 'Great experience. Would recommend%');

insert into reviews (reviewer_user_id, reviewed_user_id, rating, comment, status)
select reviewer.id, reviewed.id, 5, 'Boris lent me his snowboard – top condition. 10/10.', 'approved'
from users reviewer, users reviewed
where reviewer.email = 'ivan@gear2go.local' and reviewed.email = 'boris@gear2go.local'
  and not exists (select 1 from reviews r where r.reviewer_user_id = reviewer.id and r.reviewed_user_id = reviewed.id and r.comment like 'Boris lent me his snowboard%');

insert into reviews (reviewer_user_id, reviewed_user_id, rating, comment, status)
select reviewer.id, reviewed.id, 4, 'Maria was very helpful. Kayak was clean and ready.', 'approved'
from users reviewer, users reviewed
where reviewer.email = 'lisa@gear2go.local' and reviewed.email = 'maria@gear2go.local'
  and not exists (select 1 from reviews r where r.reviewer_user_id = reviewer.id and r.reviewed_user_id = reviewed.id and r.comment like 'Maria was very helpful.%');
